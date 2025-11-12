<?php
// Database connection
$servername = "localhost";
$username = "root";  // XAMPP default username
$password = "";      // XAMPP default password
$dbname = "school";  // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if PRN is provided
if (isset($_GET['prn'])) {
    $prn = $_GET['prn'];

    // Query the database for the student's results
    $sql = "SELECT * FROM students_cse WHERE prn = '$prn'";
    $result = $conn->query($sql);

    // If the student exists, fetch and display their results
    if ($result->num_rows > 0) {
        $student = $result->fetch_assoc();
        echo "<div class='result-container'>";
        
        // University and College details
        echo "<h2><strong>Shivaji University, Kolhapur</strong></h2>";
        echo "<h3>Dr. D.Y. Patil Pratishthan's College of Engineering</h3>";

        // Student name and PRN
        echo "<p class='student-details'><strong>Name:</strong> " . $student['name'] . "<span class='prn'>PRN: " . $student['prn'] . "</span></p>";
        
        echo "<h1>Result</h1>";
        
        // Results Table
        echo "<table class='result-table'>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>CIE 1</th>
                        <th>CIE 2</th>
                        <th>Termwork</th>
                        <th>Term End</th>
                        <th>Total Marks</th>
                        <th>Obtained Marks</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>";

        // Subjects and corresponding result columns
        $subjects = [
            'Operating System' => [
                'cie1' => 'operating_system_cie1',
                'cie2' => 'operating_system_cie2',
                'termwork' => 'operating_system_termwork',
                'termend' => 'operating_system_termend'
            ],
            'Machine Learning' => [
                'cie1' => 'machine_learning_cie1',
                'cie2' => 'machine_learning_cie2',
                'termwork' => 'machine_learning_termwork',
                'termend' => 'machine_learning_termend'
            ],
            'Database' => [
                'cie1' => 'database_cie1',
                'cie2' => 'database_cie2',
                'termwork' => 'database_termwork',
                'termend' => 'database_termend'
            ],
            'Software Engineering' => [
                'cie1' => 'software_engineering_cie1',
                'cie2' => 'software_engineering_cie2',
                'termwork' => 'software_engineering_termwork',
                'termend' => 'software_engineering_termend'
            ],
            'Data Structures' => [
                'cie1' => 'data_structures_cie1',
                'cie2' => 'data_structures_cie2',
                'termwork' => 'data_structures_termwork',
                'termend' => 'data_structures_termend'
            ]
        ];

        $total_obtained_marks = 0;
        $total_marks_possible = 775;  // Total marks possible (256 for each subject)

        $overall_status = 'Pass'; // Initially assume the student has passed all subjects

        // Loop through each subject and display the results
        foreach ($subjects as $subject => $columns) {
            // Get the individual marks for each subject
            $cie1 = $student[$columns['cie1']];
            $cie2 = $student[$columns['cie2']];
            $termwork = $student[$columns['termwork']];
            $termend = $student[$columns['termend']];

            // Calculate the total marks (CIE1 + CIE2 + Termwork + Termend)
            $total_marks = 256; // Total marks for each subject (CIE1 + CIE2 + Termwork + Termend)
            $obtained_marks = $cie1 + $cie2 + $termwork + $termend;

            // Add to total obtained marks
            $total_obtained_marks += $obtained_marks;

            // Determine pass/fail status based on Termend marks
            $status = ($termend < 28) ? 'Fail' : 'Pass';

            // If any subject has failed, set overall status to fail
            if ($status === 'Fail') {
                $overall_status = 'Fail';
            }

            echo "<tr>
                    <td>$subject</td>
                    <td>$cie1</td>
                    <td>$cie2</td>
                    <td>$termwork</td>
                    <td>$termend</td>
                    <td>$total_marks</td>
                    <td>$obtained_marks</td>
                    <td>$status</td>
                  </tr>";
        }

        // Calculate the percentage
        $percentage = ($total_obtained_marks / $total_marks_possible) * 100;

        // Display the total marks and percentage below the table
        echo "</tbody></table>";

        // Display total obtained marks, percentage, and final result
        echo "<div class='result-summary'>";
        echo "<p>Total Marks: $total_obtained_marks / $total_marks_possible</p>";
        echo "<p>Percentage: " . round($percentage, 2) . "%</p>";
        echo "<p>Status: $overall_status</p>";
        echo "</div>";

        echo "</div>";
    } else {
        echo "<p>No results found for PRN: $prn</p>";
    }
} else {
    echo "<p>Please enter a PRN to generate results.</p>";
}

// Close the database connection
$conn->close();
?>
<style>
/* Global styles */
body {
    font-family: Arial, sans-serif;
    background-color: lightgray;
    margin: 0;
    padding: 0;
}

h1 {
    color: #333;
    text-align: center;
    padding: 20px;
    background-color: #4CAF50;
    color: white;
}

h2 {
    text-align: center;
    font-weight: bold;
    color: blue;
}

h3 {
    text-align: center;
    font-size: 20px;
    color: #555;
}

.result-container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}

.student-details {
    font-size: 18px;
    color: #555;
    margin-bottom: 20px;
}

.student-details .prn {
    font-size: 18px;
    color: #4CAF50;
}

.result-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.result-table th, .result-table td {
    padding: 12px;
    text-align: center;
    border: 1px solid #ddd;
}

.result-table th {
    background-color: #4CAF50;
    color: white;
}

.result-table td {
    background-color: #f9f9f9;
}

.result-table tr:nth-child(even) {
    background-color: #f2f2f2;
}

.result-table tr:hover {
    background-color: #e9e9e9;
}

.result-summary {
    margin-top: 20px;
    padding: 10px;
    background-color: #f4f4f9;
    border-radius: 8px;
    text-align: center;
}

.result-summary p {
    font-size: 18px;
    color: #333;
    margin: 5px 0;
}

p {
    font-size: 16px;
    color: #333;
    text-align: center;
    padding: 20px;
    background-color: #f2f2f2;
}
</style>
