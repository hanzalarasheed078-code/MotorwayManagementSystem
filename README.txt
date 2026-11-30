MOTORWAY MANAGEMENT SYSTEM - STUDENT PROJECT
================================================

Technology:
- HTML: page structure and forms
- CSS: layout, colors and responsive design
- JavaScript: form confirmation and image file check
- PHP: form handling, calculations and saving records

HOW TO RUN (using XAMPP)
------------------------
1. Install and open XAMPP.
2. Start Apache.
3. Copy the complete "Motorway_Management_System" folder into:
   C:\xampp\htdocs\
4. Open your browser and visit:
   http://localhost/Motorway_Management_System/

No database setup is needed. This beginner project saves records as JSON
files inside the "data" folder.

PROJECT MODULES
---------------
1. Dashboard: shows totals of checks, challans and toll calculations.
2. Vehicle Weight Check: checks the entered vehicle weight against simple
   sample limits.
3. E-Challan: saves vehicle/owner details, CNIC demo value, violation,
   fine, speed and an optional vehicle picture. The generated challan can
   be printed using the browser's Print dialog.
4. Toll Calculator: calculates an estimated toll using:
   Distance x sample rate per kilometre.
5. VIP Protocol: displays a lane instruction with VIP vehicles assigned
   to the far-left lane in this classroom example and the fast lane kept
   clear.
6. Recent Records: displays the latest saved entries.

IMPORTANT PROJECT NOTES
-----------------------
- This is a learning/demo project, not an official motorway system.
- All weight limits and toll rates are fictional sample values. Replace
  them with verified official rules only if your instructor requires it.
- Use fictional test names and clearly fake CNIC values only. Do not enter
  real people's CNIC numbers or personal information.
- The speeding threshold is not hard-coded as a legal rule. The operator
  selects the violation reason and enters the captured speed/fine for the
  demo challan.
- The optional vehicle picture is uploaded into the "uploads" folder.
- Keep the "data" and "uploads" folders writable by PHP.

IF YOU GET A PERMISSION ERROR
-----------------------------
Make sure the data and uploads folders can be written to by the local
Apache/PHP process. On a normal XAMPP Windows setup, this usually works
without extra changes.

FOLDER STRUCTURE
----------------
Motorway_Management_System/
|-- index.php
|-- includes.php
|-- README.txt
|-- assets/
|   |-- style.css
|   |-- script.js
|-- data/
|   |-- vehicles.json
|   |-- challans.json
|   |-- trips.json
|   |-- checks.json
|-- uploads/
