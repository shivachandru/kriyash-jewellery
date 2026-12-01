<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed.']); exit; }
$data=json_decode(file_get_contents('php://input'),true) ?: [];
if (!is_string($data['csrf'] ?? null) || !hash_equals(csrf_token(),$data['csrf'])) { http_response_code(403); echo json_encode(['error'=>'Please refresh the page and try again.']); exit; }
if (!empty($data['website'])) { echo json_encode(['ok'=>true]); exit; }
$recent=$_SESSION['enquiries'] ?? [];
$recent=array_values(array_filter($recent,static fn($time)=>$time>time()-3600));
if(count($recent)>=5){http_response_code(429);echo json_encode(['error'=>'Please wait before sending another enquiry.']);exit;}
$name=trim((string)($data['name']??'')); $phone=trim((string)($data['phone']??'')); $email=trim((string)($data['email']??'')); $category=trim((string)($data['category']??'')); $message=trim((string)($data['message']??''));
if(strlen($name)<2||strlen(preg_replace('/\D/','',$phone))<10||!$category||strlen($message)<10||($email!==''&&!filter_var($email,FILTER_VALIDATE_EMAIL))){http_response_code(422);echo json_encode(['error'=>'Please check the name, phone, category, message, and email fields.']);exit;}
try{
 $statement=db()->prepare('INSERT INTO enquiries (name,phone,email,category,message) VALUES (?,?,?,?,?)');
 $statement->execute([$name,$phone,$email?:null,$category,$message]);
 $recent[]=time();$_SESSION['enquiries']=$recent;
 echo json_encode(['ok'=>true]);
}catch(Throwable $error){http_response_code(500);echo json_encode(['error'=>'We could not save this enquiry. Please contact us by phone or WhatsApp.']);}
