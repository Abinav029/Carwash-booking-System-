<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Gateway</title>
</head>
<body>
    <?php
        include('connect.php');

        require "vendor/autoload.php";
        use PHPMailer\PHPMailer\PHPMailer;
        use PHPMailer\PHPMailer\SMTP;

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->SMTPAuth = true;

        $mail->Host = "smtp-relay.brevo.com";
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->Username = "saranshabu@gmail.com";
        $mail->Password = "vGa5MxWZRDh4CpfS";
        $mail->setFrom("saranshabu@outlook.com", "AutoWash L.M.");
        $mail->addAddress($_POST['email'], $_POST['name']);

        if ($_POST['dist'] == "Mysuru")  {
            $mail->Subject = "Exciting News! Auto Wash Now Available in Your Area";
            $mail->Body = "Dear ".$_POST['name'].",

            We are thrilled to share exciting news with you! Auto Wash has expanded its services to your locality, bringing our top-notch car care right to your doorstep. Whether it's a premium exterior wash, meticulous interior detailing, or a comprehensive maintenance package, we're here to elevate your driving experience.

            Your car care appointment schedule will be updated soon and be sent in a mail within 1-3 hours. Experience the difference with Auto Wash and enjoy a pristine, showroom-ready vehicle without leaving the comfort of your home.
            Thank you for being a part of our journey. We look forward to serving you and keeping your car newer, cleaner, and ready for the road.
            
            Best regards,
            Saran,
            Team AutoWash";
            $mail->send();
        }
        // ... Repeat the elseif conditions for other locations ...
        elseif ($_POST['dist'] == "Mysore") {
            $mail->Subject = "Exciting News! Auto Wash Now Available in Your Area";
            $mail->Body = "Dear ".$_POST['name'].",

            We are thrilled to share exciting news with you! Auto Wash has expanded its services to your locality, bringing our top-notch car care right to your doorstep. Whether it's a premium exterior wash, meticulous interior detailing, or a comprehensive maintenance package, we're here to elevate your driving experience.

            Your car care appointment schedule will be updated soon and be send in a mail within 1-3 hours. Experience the difference with Auto Wash and enjoy a pristine, showroom-ready vehicle without leaving the comfort of your home.
            Thank you for being a part of our journey. We look forward to serving you and keeping your car newer, cleaner, and ready for the road.
            
            Best regards,
            Abinav,
            Team AutoWash";
            $mail->send();
        }
        elseif ($_POST['dist'] == "Vadakara") {
            $mail->Subject = "Exciting News! Auto Wash Now Available in Your Area";
            $mail->Body = "Dear ".$_POST['name'].",

            We are thrilled to share exciting news with you! Auto Wash has expanded its services to your locality, bringing our top-notch car care right to your doorstep. Whether it's a premium exterior wash, meticulous interior detailing, or a comprehensive maintenance package, we're here to elevate your driving experience.

            Your car care appointment schedule will be updated soon and be send in a mail within 1-3 hours. Experience the difference with Auto Wash and enjoy a pristine, showroom-ready vehicle without leaving the comfort of your home.
            Thank you for being a part of our journey. We look forward to serving you and keeping your car newer, cleaner, and ready for the road.
            
            Best regards,
            Saran,
            Team AutoWash";
            $mail->send();
        }
        elseif ($_POST['dist'] == "Badagara") {
            $mail->Subject = "Exciting News! Auto Wash Now Available in Your Area";
            $mail->Body = "Dear ".$_POST['name'].",

            We are thrilled to share exciting news with you! Auto Wash has expanded its services to your locality, bringing our top-notch car care right to your doorstep. Whether it's a premium exterior wash, meticulous interior detailing, or a comprehensive maintenance package, we're here to elevate your driving experience.

            Your car care appointment schedule will be updated soon and be send in a mail within 1-3 hours. Experience the difference with Auto Wash and enjoy a pristine, showroom-ready vehicle without leaving the comfort of your home.
            Thank you for being a part of our journey. We look forward to serving you and keeping your car newer, cleaner, and ready for the road.
            
            Best regards,
            Saran,
            Team AutoWash";
            $mail->send();
        }
        elseif ($_POST['dist'] == "Kalpetta") {
            $mail->Subject = "Exciting News! Auto Wash Now Available in Your Area";
            $mail->Body = "Dear ".$_POST['name'].",

            We are thrilled to share exciting news with you! Auto Wash has expanded its services to your locality, bringing our top-notch car care right to your doorstep. Whether it's a premium exterior wash, meticulous interior detailing, or a comprehensive maintenance package, we're here to elevate your driving experience.

            Your car care appointment schedule will be updated soon and be send in a mail within 1-3 hours. Experience the difference with Auto Wash and enjoy a pristine, showroom-ready vehicle without leaving the comfort of your home.
            Thank you for being a part of our journey. We look forward to serving you and keeping your car newer, cleaner, and ready for the road.
            
            Best regards,
            Gautham,
            Team AutoWash";
            $mail->send();
        }
        elseif ($_POST['dist'] == "Chennai") {
            $mail->Subject = "Exciting News! Auto Wash Now Available in Your Area";
            $mail->Body = "Dear ".$_POST['name'].",

            We are thrilled to share exciting news with you! Auto Wash has expanded its services to your locality, bringing our top-notch car care right to your doorstep. Whether it's a premium exterior wash, meticulous interior detailing, or a comprehensive maintenance package, we're here to elevate your driving experience.

            Your car care appointment schedule will be updated soon and be send in a mail within 1-3 hours.. Experience the difference with Auto Wash and enjoy a pristine, showroom-ready vehicle without leaving the comfort of your home.
            Thank you for being a part of our journey. We look forward to serving you and keeping your car newer, cleaner, and ready for the road.
            
            Best regards,
            Arjun,
            Team AutoWash";
            $mail->send();
            
        }
        else {
            $mail->Subject = "Thank You for Your Interest Auto Wash Update";
            $mail->Body = "Dear ".$_POST['name'].",

            Thank you for expressing interest in Auto Wash. While we appreciate your enthusiasm, we regret to inform you that our services are not currently available in your area. We are continuously expanding, and your interest fuels our determination to reach new locations.

            Rest assured, we are actively exploring opportunities to bring AutoWash to more areas, including yours. Keep an eye on our updates, and we will notify you as soon as our services become available in your locality.
            
            We appreciate your understanding and hope to serve you in the near future.
            
            Best regards,
            Abinav,
            Team AutoWash";
            $mail->send();
        }

        $serviceDate = $_POST['service_date'];
        $serviceLocation = $_POST['dist'];

        // Function to allocate a time slot based on your business logic
        function allocateTimeSlot($con, $serviceDate, $serviceLocation)
        {
            // Get the existing allocated times for the given date and location
            $existingTimesSql = "SELECT time FROM autowash2 WHERE service_date = '$serviceDate' AND dist = '$serviceLocation'";
            $resultExistingTimes = $con->query($existingTimesSql);
            $existingTimes = [];

            while ($row = $resultExistingTimes->fetch_assoc()) {
                $existingTimes[] = $row['time'];
            }

            // Define the available time slots
            $availableTimeSlots = ['08:00 AM', '10:00 AM', '12:00 PM', '02:00 PM', '04:00 PM', '06:00 PM', '08:00 PM', '10:00 PM'];

            // Find the first available time slot
            $allocatedTime = array_values(array_diff($availableTimeSlots, $existingTimes))[0];

            // Check if all slots are filled; if so, schedule for the next available day
            while (!$allocatedTime) {
                $nextDay = getNextAvailableDay($con, $serviceLocation);
                $allocatedTime = array_values(array_diff($availableTimeSlots, getBookedTimes($con, $nextDay, $serviceLocation)))[0];

                // Update the service date in the database
                $updateDateSql = "UPDATE autowash2 SET service_date = '$nextDay' WHERE service_date = '$serviceDate' AND dist = '$serviceLocation'";
                $con->query($updateDateSql);

                // Check again for an available time slot
                $allocatedTime = array_values(array_diff($availableTimeSlots, getBookedTimes($con, $nextDay, $serviceLocation)))[0];
            }

            return $allocatedTime;
        }

        // Function to get the next available day for a given location
        function getNextAvailableDay($con, $serviceLocation)
        {
            // Find the next available day by checking the database for booked dates
            $today = date('Y-m-d');
            $nextDay = $today;

            while (count(getBookedDates($con, $nextDay, $serviceLocation)) >= 6) {
                $nextDay = date('Y-m-d', strtotime($nextDay . ' + 1 day'));
            }

            return $nextDay;
        }

        // Function to get the booked times for a given date and location
        function getBookedTimes($con, $serviceDate, $serviceLocation)
        {
            $bookedTimesSql = "SELECT allocated_time FROM autowash2 WHERE service_date = '$serviceDate' AND dist = '$serviceLocation'";
            $resultBookedTimes = $con->query($bookedTimesSql);
            $bookedTimes = [];

            while ($row = $resultBookedTimes->fetch_assoc()) {
                $bookedTimes[] = $row['time'];
            }

            return $bookedTimes;
        }

        // Function to get the booked dates for a given day and location
        function getBookedDates($con, $serviceDate, $serviceLocation)
        {
            $bookedDatesSql = "SELECT service_date FROM autowash2 WHERE service_date = '$serviceDate' AND dist = '$serviceLocation'";
            $resultBookedDates = $con->query($bookedDatesSql);
            $bookedDates = [];

            while ($row = $resultBookedDates->fetch_assoc()) {
                $bookedDates[] = $row['service_date'];
            }

            return $bookedDates;
        }

        if (isset($_POST['submit'])!='') {
            // If it's the first customer for the location, allocate the first slot
            $serviceDate = $_POST['service_date'];
            $serviceLocation = $_POST['dist'];
            $sqlCheckDateLocation = "SELECT * FROM autowash2 WHERE service_date = '$serviceDate' AND dist = '$serviceLocation'";
            $resultCheckDateLocation = $con->query($sqlCheckDateLocation);

            if ($resultCheckDateLocation->num_rows == 0) {
                $allocatedTime = '8:00 AM';  // Corrected time format
                $sql = "INSERT INTO autowash2 VALUES('".$_POST['name']."', '".$_POST['email']."', '".$_POST['drop']."', '".$_POST['line1']."', '".$_POST['line2']."', '".$_POST['dist']."', '".$_POST['service_date']."', '$allocatedTime');";
                $mail->Subject = "Auto Wash Appointment Details";
                $mail->Body = "Dear ".$_POST['name'].",

                Thank you for choosing Auto Wash! Your car care appointment is confirmed for ".$_POST['service_date']." at ".$allocatedTime." Our team will be ready to provide our services and make your car shine.

                We appreciate your trust in Auto Wash, and we look forward to exceeding your expectations.

                Best regards,
                Abinav,
                Team AutoWash";

                $mail->send();

            } else {
                // If not the first customer, proceed as usual
                $allocatedTime = allocateTimeSlot($con, $serviceDate, $serviceLocation);
                $sql = "INSERT INTO autowash2 VALUES('".$_POST['name']."', '".$_POST['email']."', '".$_POST['drop']."', '".$_POST['line1']."', '".$_POST['line2']."', '".$_POST['dist']."', '".$_POST['service_date']."', '$allocatedTime');";
                $mail->Subject = "Auto Wash Appointment Details";
                $mail->Body = "Dear ".$_POST['name'].",

                Thank you for choosing Auto Wash! Your car care appointment is confirmed for ".$_POST['service_date']." at ".$allocatedTime." Our team will be ready to provide our services and make your car shine.

                We appreciate your trust in Auto Wash, and we look forward to exceeding your expectations.

                Best regards,
                Abinav,
                Team AutoWash";

                $mail->send(); 
            }


            if ($con->query($sql)) {
                header("Location: redirect.html");
                echo "Row Inserted";
            } else {
                echo "Not able to insert";
            }
        }
    ?>
</body>
</html>
