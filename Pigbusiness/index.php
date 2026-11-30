<?php require_once __DIR__.'/app/Config/Config.php'; require_once __DIR__.'/app/Models/Models.php'; require_once __DIR__.'/app/Controllers/Controllers.php';
$uri=trim(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),'/');
$script=trim(dirname($_SERVER['SCRIPT_NAME']),'/');
if($script&&str_starts_with($uri,$script))$uri=substr($uri,strlen($script));
$uri=trim($uri,'/');
$parts=explode('/',$uri?:'home');
$route=$parts[0]?:'home';
switch($route){
 case 'home': (new HomeController())->index(); break;
 case 'sourcing': (new SourcingController())->index(); break;
 case 'wholesale': (new WholesaleController())->index(); break;
 case 'dispatch': (new DispatchController())->index(); break;
 case 'auth': (isset($parts[1])&&$parts[1]=='register')?(new AuthController())->register():(new AuthController())->login(); break;
 case 'owner': (new OwnerController())->index(); break;
 case 'logout': (new AuthController())->logout(); break;
 default: http_response_code(404); echo '404 Not Found: '.htmlspecialchars($route);
}
