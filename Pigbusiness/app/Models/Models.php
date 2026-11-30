<?php
require_once __DIR__.'/../Config/Config.php';
class User{public function create($e,$p,$role='user'){ $s=db()->prepare("INSERT INTO users (email,password,role) VALUES (?,?,?)"); return $s->execute([$e,password_hash($p,PASSWORD_DEFAULT),$role]);}
public function findByEmail($e){$s=db()->prepare("SELECT * FROM users WHERE email=?");$s->execute([$e]);return $s->fetch();}
}
class PigOffer{public function create($d){$s=db()->prepare("INSERT INTO pig_offers (seller_name,contact_number,province,municipality,barangay,source_type,headcount,est_weight_kg,offered_price_per_kg_php,status,notes) VALUES (?,?,?,?,?,?,?,?,?,?,?)");return $s->execute([$d['seller_name'],$d['contact_number'],$d['province'],$d['municipality'],$d['barangay'],$d['source_type'],$d['headcount'],$d['est_weight_kg'],$d['offered_price_per_kg_php'],'pending',$d['notes']??'']);}
public function all(){return db()->query("SELECT * FROM pig_offers ORDER BY id DESC")->fetchAll();}
public function updateStatus($id,$status){$s=db()->prepare("UPDATE pig_offers SET status=? WHERE id=?");return $s->execute([$status,$id]);}
public function delete($id){$s=db()->prepare("DELETE FROM pig_offers WHERE id=?");return $s->execute([$id]);}
}
class InventoryBatch{public function available(){return db()->query("SELECT * FROM inventory_batches WHERE status='available' ORDER BY id DESC")->fetchAll();}
public function all(){return db()->query("SELECT * FROM inventory_batches ORDER BY id DESC")->fetchAll();}
public function find($id){$s=db()->prepare("SELECT * FROM inventory_batches WHERE id=?");$s->execute([$id]);return $s->fetch();}
}
class WholesaleOrder{public function create($d){$s=db()->prepare("INSERT INTO wholesale_orders (order_code,business_name,buyer_contact_name,phone,email,destination_city,destination_province,municipality,barangay,batch_id,heads_ordered,total_weight_kg,price_per_kg_php,total_amount_php,payment_status,order_status,category) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");return $s->execute([$d['order_code'],$d['business_name'],$d['buyer_contact_name'],$d['phone'],$d['email'],$d['destination_city'],$d['destination_province'],$d['municipality']??'',$d['barangay']??'',$d['batch_id'],$d['heads_ordered'],$d['total_weight_kg'],$d['price_per_kg_php'],$d['total_amount_php'],'unpaid','Preparing',$d['category']??'Other']);}
public function find($code){$s=db()->prepare("SELECT o.*,b.batch_code,b.grade_type,d.trip_code,d.status trip_status,d.driver_name,d.vehicle_plate,d.route_summary,d.eta_time,d.actual_arrival FROM wholesale_orders o LEFT JOIN inventory_batches b ON o.batch_id=b.id LEFT JOIN delivery_trips d ON d.order_id=o.id WHERE o.order_code=?");$s->execute([$code]);return $s->fetch();}
public function all(){return db()->query("SELECT * FROM wholesale_orders ORDER BY id DESC")->fetchAll();}
}
class DeliveryTrip{public function all(){return db()->query("SELECT t.*,o.order_code,o.business_name,o.destination_city FROM delivery_trips t JOIN wholesale_orders o ON t.order_id=o.id ORDER BY t.id DESC")->fetchAll();}
}
class Transaction{public function log($type,$ref,$amount,$desc){$s=db()->prepare("INSERT INTO transactions (type,ref_id,amount,description) VALUES (?,?,?,?)");return $s->execute([$type,$ref,$amount,$desc]);}
public function all(){return db()->query("SELECT * FROM transactions ORDER BY id DESC")->fetchAll();}
}
class ChatLog{public function save($sid,$sender,$msg,$intent='general',$ref=''){$s=db()->prepare("INSERT INTO chat_logs (session_id,sender,message,intent,ref_code) VALUES (?,?,?,?,?)");return $s->execute([$sid,$sender,$msg,$intent,$ref]);}
public function recent(){return db()->query("SELECT * FROM chat_logs ORDER BY id DESC LIMIT 50")->fetchAll();}
}
