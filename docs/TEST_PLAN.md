# Test Plan — Online Cooking Class Booking System

Run on a local XAMPP installation after importing the schema and seed data. Record actual result and evidence before submission.

| ID | Test | Steps / input | Expected result |
|---|---|---|---|
| T01 | Initial admin setup | Open `?r=admin.setup`, submit valid details | Admin is created and redirected to login |
| T02 | One-time setup closure | Open `?r=admin.setup` again | Setup page is unavailable |
| T03 | Student registration | Register with valid username/email/password | Student account is saved; login prompt appears |
| T04 | Duplicate email | Register using an existing email | Registration is rejected with a clear message |
| T05 | Weak password | Register with fewer than 8 characters | Server rejects the registration |
| T06 | Successful login | Submit correct credentials | Session starts and student dashboard opens |
| T07 | Invalid login | Submit incorrect password | Access is denied; user remains on login page |
| T08 | Protected page | Open student bookings without login | Redirected to login |
| T09 | Role authorization | Log in as student and open admin route | Access is denied |
| T10 | Add chef | Admin submits valid chef details | Chef appears in chef list |
| T11 | Create class | Admin selects chef, future date, price and capacity | Class is saved and listed |
| T12 | Student booking | Student books a class with seats available | Booking is stored as pending |
| T13 | Duplicate booking | Same student books the same class again | Duplicate active booking is rejected |
| T14 | Capacity protection | Fill all available seats, then attempt another booking | Additional booking is rejected |
| T15 | Booking status | Admin changes pending to confirmed/cancelled | Updated status is shown to student and admin |
| T16 | CSRF protection | Submit a modifying form without a valid token | Request is rejected |
| T17 | Search classes | Type a class/chef keyword in search field | Non-matching cards are hidden |
| T18 | JSON endpoint | Log in and open `?r=api.classes` | Valid JSON list of upcoming classes is returned |

## Evidence checklist
- Screenshot of student registration and login.
![alt text](<Screenshot 2026-12-07 162313.png>)
![alt text](<Screenshot 2026-12-07 162354.png>)
- Screenshot of admin dashboard, chef list and class list.
![alt text](<Screenshot 2026-12-07 161800.png>)
- Screenshot of student booking and admin booking confirmation.
![alt text](<Screenshot 2026-12-07 162518.png>)
![alt text](<Screenshot 2026-12-07 162052.png>)
- Browser screenshot showing responsive layout at a narrow width.
![alt text](<Screenshot 2026-12-07 161949.png>)

## 2-3 minute demo video
https://drive.google.com/file/d/1a0nd_cwoFIq_y2SHVHL1W45F-ZwUNtj-/view?usp=drive_link