<?php require_once __DIR__.'/../../app/Config/Config.php'; require_once __DIR__.'/../../app/Models/Models.php'; require_once __DIR__.'/../../app/Controllers/Controllers.php';
header('Content-Type: application/json');
$ep=$_GET['endpoint']??'';
$in=json_decode(file_get_contents('php://input'),true)??$_POST;
switch($ep){
 case 'batches': echo json_encode((new InventoryBatch())->available()); break;
 case 'sell-offer':
   if(!isset($in['seller_name'])){$in=$_POST;}
   (new PigOffer())->create($in); echo json_encode(['success'=>true]); break;
 case 'send-verification':
   $email=$in['email']??'';
   $code=str_pad((string)rand(0,999999),6,'0',STR_PAD_LEFT);
   db()->prepare("INSERT INTO order_verifications (email,code_hash) VALUES (?,?)")->execute([$email,password_hash($code,PASSWORD_DEFAULT)]);
   @mail($email,'Your '.APP_NAME.' verification code','Your verification code is '.$code);
   echo json_encode(['success'=>true,'code'=>$code]); break;
  case 'wholesale-order':
   if(!isset($in['business_name'])){$in=$_POST;}
   $email=$in['email']??'';
   $vr=db()->prepare("SELECT * FROM order_verifications WHERE email=? ORDER BY id DESC LIMIT 1");$vr->execute([$email]);$v=$vr->fetch();
   if(!$v||!password_verify($in['code']??'',$v['code_hash'])){echo json_encode(['success'=>false,'error'=>'Invalid or missing verification code']);break;}
   db()->prepare("DELETE FROM order_verifications WHERE email=?")->execute([$email]);
   $heads=(int)$in['heads_ordered'];
   $cat=$in['category']??'Other';
   $b=(isset($in['batch_id'])&&$in['batch_id']!=='')?(new InventoryBatch())->find((int)$in['batch_id']):null;
   if($b){$tw=$b['total_weight_kg']/$b['headcount']*$heads;}else{$per=['Lechon Prime'=>25,'Commercial Meat'=>90,'Other'=>60];$tw=$heads*($per[$cat]??60);}
   $price=(float)$in['price_per_kg_php'];
   $in['total_weight_kg']=round($tw,2);
   $in['total_amount_php']=round($tw*$price,2);
   $in['order_code']='ORD-'.date('Ymd').'-'.str_pad(rand(1,9999),4,'0',STR_PAD_LEFT);
   $in['category']=$cat;
   (new WholesaleOrder())->create($in); echo json_encode(['success'=>true,'order_code'=>$in['order_code']]); break;
 case 'track-order':
   $code=$_GET['code']??$in['code']??'';
   echo json_encode((new WholesaleOrder())->find($code)?:['error'=>'not found']); break;
 case 'register':
   $u=new User(); $u->create($in['email'],$in['password'],'user'); echo json_encode(['success'=>true]); break;
 case 'login':
   $u=(new User())->findByEmail($in['email']); if($u && password_verify($in['password'],$u['password'])){ $_SESSION['user']=$u; echo json_encode(['success'=>true,'role'=>$u['role']]); } else { http_response_code(401); echo json_encode(['error'=>'invalid']); } break;
case 'confirm-offer':
   (new PigOffer())->updateStatus((int)$in['id'],$in['status']??'confirmed');
   (new Transaction())->log('sell_offer',(int)$in['id'],(float)($in['amount']??0),($in['description']??'').' | Heads sold: '.(int)($in['heads_sold']??0));
   (new PigOffer())->delete((int)$in['id']);
   echo json_encode(['success'=>true]); break;
  case 'chat':
   $msg=$in['message']??''; $sender=$in['sender']??'user'; $ref=$in['ref_code']??'';
   $r=(new ChatbotController())->reply($msg);
   (new ChatLog())->save($in['session_id']??'anon',$sender,$msg,$r['intent'],$ref);
   if($sender==='owner'){echo json_encode(['success'=>true]);}else{echo json_encode($r);} break;
  case 'delete-offer':
   (new PigOffer())->delete((int)$in['id']); echo json_encode(['success'=>true]); break;
  case 'chat-logs':
   echo json_encode((new ChatLog())->recent()); break;
  default: http_response_code(404); echo json_encode(['error'=>'unknown endpoint']);
}
