<?php
class PageController {
 public function home(): void { if(!current_user()) redirect('login'); $u=current_user(); if($u['role']==='admin') redirect('admin.dashboard'); redirect('student.dashboard'); }
 public function classes(): void { require_login(); render('student/classes',['title'=>'Cooking classes','classes'=>(new CookingClass())->all(true)]); }
 public function chefs(): void { require_login(); render('student/chefs',['title'=>'Our chefs','chefs'=>(new Chef())->all()]); }
 public function notFound(): void { render('errors/not_found',['title'=>'Page not found']); }
}
