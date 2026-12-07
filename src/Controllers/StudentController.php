<?php
class StudentController {
 public function dashboard(): void { $u=require_role('student'); $classes=(new CookingClass())->all(true); render('student/dashboard',['title'=>'Home','classes'=>array_slice($classes,0,3),'user'=>$u]); }
 public function book(): void { post_only(); Csrf::verify(); $u=require_role('student'); try { $msg=(new Booking())->create((int)($_POST['class_id']??0),(int)$u['user_id']); flash($msg); } catch(Throwable $e) { flash($e->getMessage(),'error'); } redirect('student.bookings'); }
 public function bookings(): void { $u=require_role('student'); render('student/bookings',['title'=>'My bookings','bookings'=>(new Booking())->forStudent((int)$u['user_id'])]); }
 public function cancelBooking(): void { post_only(); Csrf::verify(); $u=require_role('student'); try { (new Booking())->cancel((int)($_POST['booking_id']??0),(int)$u['user_id']); flash('Booking cancelled.'); } catch(Throwable $e) { flash($e->getMessage(),'error'); } redirect('student.bookings'); }
}
