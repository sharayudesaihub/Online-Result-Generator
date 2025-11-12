<?php
// Database connection
$servername = "localhost";
$username = "root";  // XAMPP default username
$password = "";      // XAMPP default password
$dbname = "school2";  // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Debugging - Output the raw POST data to see what is coming from the frontend
echo '<pre>';
print_r($_POST);
echo '</pre>';

foreach ($_POST['prn'] as $key => $prn) {
    $name = $_POST['name'][$key];

    // Computer Science and Engineering Table Insert
    if (isset($_POST['operating_system_cie1'][$key])) {
        $stmt_cse = $conn->prepare("INSERT INTO students_cse (prn, name, operating_system_cie1, operating_system_cie2, operating_system_termwork, operating_system_termend, 
                                    machine_learning_cie1, machine_learning_cie2, machine_learning_termwork, machine_learning_termend, 
                                    database_cie1, database_cie2, database_termwork, database_termend, 
                                    software_engineering_cie1, software_engineering_cie2, software_engineering_termwork, software_engineering_termend, 
                                    data_structures_cie1, data_structures_cie2, data_structures_termwork, data_structures_termend)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt_cse->bind_param("ssdddddddddddddddddd", $prn, $name, 
            $_POST['operating_system_cie1'][$key], $_POST['operating_system_cie2'][$key], $_POST['operating_system_termwork'][$key], $_POST['operating_system_termend'][$key],
            $_POST['machine_learning_cie1'][$key], $_POST['machine_learning_cie2'][$key], $_POST['machine_learning_termwork'][$key], $_POST['machine_learning_termend'][$key],
            $_POST['database_cie1'][$key], $_POST['database_cie2'][$key], $_POST['database_termwork'][$key], $_POST['database_termend'][$key],
            $_POST['software_engineering_cie1'][$key], $_POST['software_engineering_cie2'][$key], $_POST['software_engineering_termwork'][$key], $_POST['software_engineering_termend'][$key],
            $_POST['data_structures_cie1'][$key], $_POST['data_structures_cie2'][$key], $_POST['data_structures_termwork'][$key], $_POST['data_structures_termend'][$key]
        );

        if ($stmt_cse->execute()) {
            echo "New record created successfully for Computer Science and Engineering student PRN: $prn<br>";
        } else {
            echo "Error: " . $stmt_cse->error . "<br>";
        }
        $stmt_cse->close();
    }

    // Electrical Engineering Table Insert
    if (isset($_POST['analog_cie1'][$key])) {
        $stmt_ee = $conn->prepare("INSERT INTO students_ee (prn, name, analog_cie1, analog_cie2, analog_termwork, analog_termend, 
                                    mathematics1_cie1, mathematics1_cie2, mathematics1_termwork, mathematics1_termend, 
                                    environmental_studies_cie1, environmental_studies_cie2, environmental_studies_termwork, environmental_studies_termend, 
                                    basic_electrical_engineering_cie1, basic_electrical_engineering_cie2, basic_electrical_engineering_termwork, basic_electrical_engineering_termend, 
                                    digital_signals_cie1, digital_signals_cie2, digital_signals_termwork, digital_signals_termend)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt_ee->bind_param("ssdddddddddddddddddd", $prn, $name, 
            $_POST['analog_cie1'][$key], $_POST['analog_cie2'][$key], $_POST['analog_termwork'][$key], $_POST['analog_termend'][$key],
            $_POST['mathematics1_cie1'][$key], $_POST['mathematics1_cie2'][$key], $_POST['mathematics1_termwork'][$key], $_POST['mathematics1_termend'][$key],
            $_POST['environmental_studies_cie1'][$key], $_POST['environmental_studies_cie2'][$key], $_POST['environmental_studies_termwork'][$key], $_POST['environmental_studies_termend'][$key],
            $_POST['basic_electrical_engineering_cie1'][$key], $_POST['basic_electrical_engineering_cie2'][$key], $_POST['basic_electrical_engineering_termwork'][$key], $_POST['basic_electrical_engineering_termend'][$key],
            $_POST['digital_signals_cie1'][$key], $_POST['digital_signals_cie2'][$key], $_POST['digital_signals_termwork'][$key], $_POST['digital_signals_termend'][$key]
        );

        if ($stmt_ee->execute()) {
            echo "New record created successfully for Electrical Engineering student PRN: $prn<br>";
        } else {
            echo "Error: " . $stmt_ee->error . "<br>";
        }
        $stmt_ee->close();
    }

    // Civil Engineering Table Insert
    if (isset($_POST['architecture_cie1'][$key])) {
        $stmt_ce = $conn->prepare("INSERT INTO students_ce (prn, name, architecture_cie1, architecture_cie2, architecture_termwork, architecture_termend, 
                                    measurements_cie1, measurements_cie2, measurements_termwork, measurements_termend, 
                                    civilization_cie1, civilization_cie2, civilization_termwork, civilization_termend, 
                                    civil_services_cie1, civil_services_cie2, civil_services_termwork, civil_services_termend, 
                                    mathematics3_cie1, mathematics3_cie2, mathematics3_termwork, mathematics3_termend)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt_ce->bind_param("ssdddddddddddddddddd", $prn, $name, 
            $_POST['architecture_cie1'][$key], $_POST['architecture_cie2'][$key], $_POST['architecture_termwork'][$key], $_POST['architecture_termend'][$key],
            $_POST['measurements_cie1'][$key], $_POST['measurements_cie2'][$key], $_POST['measurements_termwork'][$key], $_POST['measurements_termend'][$key],
            $_POST['civilization_cie1'][$key], $_POST['civilization_cie2'][$key], $_POST['civilization_termwork'][$key], $_POST['civilization_termend'][$key],
            $_POST['civil_services_cie1'][$key], $_POST['civil_services_cie2'][$key], $_POST['civil_services_termwork'][$key], $_POST['civil_services_termend'][$key],
            $_POST['mathematics3_cie1'][$key], $_POST['mathematics3_cie2'][$key], $_POST['mathematics3_termwork'][$key], $_POST['mathematics3_termend'][$key]
        );

        if ($stmt_ce->execute()) {
            echo "New record created successfully for Civil Engineering student PRN: $prn<br>";
        } else {
            echo "Error: " . $stmt_ce->error . "<br>";
        }
        $stmt_ce->close();
    }

    // Data Science and Engineering Table Insert
    if (isset($_POST['discrete_mathematics_cie1'][$key])) {
        $stmt_dse = $conn->prepare("INSERT INTO students_dse (prn, name, discrete_mathematics_cie1, discrete_mathematics_cie2, discrete_mathematics_termwork, discrete_mathematics_termend, 
                                    data_analysis_cie1, data_analysis_cie2, data_analysis_termwork, data_analysis_termend, 
                                    software_engineering_cie1, software_engineering_cie2, software_engineering_termwork, software_engineering_termend, 
                                    cyber_security_cie1, cyber_security_cie2, cyber_security_termwork, cyber_security_termend, 
                                    internet_of_things_cie1, internet_of_things_cie2, internet_of_things_termwork, internet_of_things_termend)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt_dse->bind_param("ssdddddddddddddddddd", $prn, $name, 
            $_POST['discrete_mathematics_cie1'][$key], $_POST['discrete_mathematics_cie2'][$key], $_POST['discrete_mathematics_termwork'][$key], $_POST['discrete_mathematics_termend'][$key],
            $_POST['data_analysis_cie1'][$key], $_POST['data_analysis_cie2'][$key], $_POST['data_analysis_termwork'][$key], $_POST['data_analysis_termend'][$key],
            $_POST['software_engineering_cie1'][$key], $_POST['software_engineering_cie2'][$key], $_POST['software_engineering_termwork'][$key], $_POST['software_engineering_termend'][$key],
            $_POST['cyber_security_cie1'][$key], $_POST['cyber_security_cie2'][$key], $_POST['cyber_security_termwork'][$key], $_POST['cyber_security_termend'][$key],
            $_POST['internet_of_things_cie1'][$key], $_POST['internet_of_things_cie2'][$key], $_POST['internet_of_things_termwork'][$key], $_POST['internet_of_things_termend'][$key]
        );

        if ($stmt_dse->execute()) {
            echo "New record created successfully for Data Science and Engineering student PRN: $prn<br>";
        } else {
            echo "Error: " . $stmt_dse->error . "<br>";
        }
        $stmt_dse->close();
    }
}

// Close the connection
$conn->close();
?>
