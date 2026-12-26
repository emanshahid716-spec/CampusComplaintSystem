<?php
if (session_status() === PHP_SESSION_NONE) { session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']); session_start(); }
function baseUrl(): string { $dir=str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'])); $dir=preg_replace('#/(student|admin|staff|handler)$#','',$dir); return rtrim($dir,'/'); }
function isLoggedIn(): bool { return isset($_SESSION['user_id'],$_SESSION['role']); }
function currentRole(): ?string { return $_SESSION['role']??null; }
function dashboardFor(string $role): string { $map=['admin'=>'/admin/dashboard.php','student'=>'/student/dashboard.php','staff'=>'/staff/dashboard.php','handler'=>'/handler/dashboard.php']; return baseUrl().($map[$role]??'/login.php'); }
function requireRole(string|array $roles): void { if(!isLoggedIn()){ $_SESSION['flash']=['type'=>'warning','message'=>'Please log in to continue.']; header('Location: '.baseUrl().'/login.php'); exit; } $roles=(array)$roles; if(!in_array($_SESSION['role'],$roles,true)){ $_SESSION['flash']=['type'=>'danger','message'=>'Access denied.']; header('Location: '.dashboardFor($_SESSION['role'])); exit; } }
function redirectIfLoggedIn(): void { if(isLoggedIn()){header('Location: '.dashboardFor($_SESSION['role']));exit;} }
function loginUser(array $u): void { session_regenerate_id(true); $_SESSION['user_id']=(int)$u['id']; $_SESSION['name']=$u['name']; $_SESSION['role']=$u['role']; }
function logoutUser(): void { $_SESSION=[]; if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);} session_destroy(); }
