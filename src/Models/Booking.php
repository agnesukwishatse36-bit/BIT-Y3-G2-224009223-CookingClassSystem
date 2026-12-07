<?php
class Booking {
 private PDO $db; public function __construct(){ $this->db=Database::connect(); }
 public function create(int $classId,int $studentId): string {
  $this->db->beginTransaction(); try {
   $s=$this->db->prepare('SELECT capacity,class_date FROM classes WHERE class_id=? FOR UPDATE'); $s->execute([$classId]); $c=$s->fetch(); if(!$c || strtotime($c['class_date'])<=time()) throw new RuntimeException('This class is unavailable.');
   $s=$this->db->prepare("SELECT COUNT(*) FROM bookings WHERE class_id=? AND status IN ('pending','confirmed')"); $s->execute([$classId]); if((int)$s->fetchColumn()>=(int)$c['capacity']) throw new RuntimeException('Sorry, this class is fully booked.');
   $s=$this->db->prepare("SELECT COUNT(*) FROM bookings WHERE class_id=? AND student_id=? AND status IN ('pending','confirmed')"); $s->execute([$classId,$studentId]); if((int)$s->fetchColumn()>0) throw new RuntimeException('You have already booked this class.');
   $s=$this->db->prepare("INSERT INTO bookings(class_id,student_id,status) VALUES(?,?,'pending')"); $s->execute([$classId,$studentId]); $this->db->commit(); return 'Your booking was submitted. Payment is arranged with the administrator; your booking is pending confirmation.';
  } catch(Throwable $e) { if($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
 }
 public function forStudent(int $id): array { $s=$this->db->prepare('SELECT b.*,c.title,c.class_date,c.price,ch.full_name AS chef_name FROM bookings b JOIN classes c ON c.class_id=b.class_id JOIN chefs ch ON ch.chef_id=c.chef_id WHERE b.student_id=? ORDER BY b.booked_at DESC'); $s->execute([$id]); return $s->fetchAll(); }
 public function all(): array { return $this->db->query('SELECT b.*,u.username,u.email,c.title,c.class_date,c.price FROM bookings b JOIN users u ON u.user_id=b.student_id JOIN classes c ON c.class_id=b.class_id ORDER BY b.booked_at DESC')->fetchAll(); }
 public function updateStatus(int $id,string $status): void { if(!in_array($status,['pending','confirmed','cancelled'],true)) throw new InvalidArgumentException('Invalid booking status.'); $s=$this->db->prepare('UPDATE bookings SET status=? WHERE booking_id=?'); $s->execute([$status,$id]); }
 public function cancel(int $bookingId,int $studentId): void { $s=$this->db->prepare("UPDATE bookings SET status='cancelled' WHERE booking_id=? AND student_id=? AND status='pending'"); $s->execute([$bookingId,$studentId]); if(!$s->rowCount()) throw new RuntimeException('Only pending bookings can be cancelled.'); }
}
