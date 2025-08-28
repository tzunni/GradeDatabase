<?php

function connectDB() {
    $servername = "#########";
    $username = "#########";
    $password = "#########";
    $dbname = "#########";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}

function listProfessorClasses($ssn) {
    $conn = connectDB();

    $sql = "SELECT Professors.title, Sections.classroom, Sections.meetingdays, Sections.starttime, Sections.endtime
            FROM Sections
            INNER JOIN Professors ON Sections.profssn = Professors.ssn
            WHERE Professors.ssn = $ssn;";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table style='border-collapse: collapse; width: 100%;' border='1'><tr><th style='background-color: lightgray;'>Title</th><th style='background-color: lightgray;'>Classroom</th><th style='background-color: lightgray;'>Meeting Days</th><th style='background-color: lightgray;'>Time</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr><td style='background-color: #f2f2f2;'>" . $row["title"]. "</td><td style='background-color: #f2f2f2;'>" . $row["classroom"]. "</td><td style='background-color: #f2f2f2;'>" . $row["meetingdays"]. "</td><td style='background-color: #f2f2f2;'>" . $row["starttime"]. " - " . $row["endtime"]. "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "0 results";
    }
    $conn->close();
}

function countGrades($courseid, $sectionid) {
    $conn = connectDB();

    $sql = "SELECT grade, COUNT(*) AS count
            FROM Enrollment
            WHERE secid = $sectionid AND cid = $courseid
            GROUP BY grade";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table style='border-collapse: collapse; width: 100%;' border='1'><tr><th style='background-color: lightgray;'>Grade</th><th style='background-color: lightgray;'>Count</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr><td style='background-color: #f2f2f2;'>" . $row["grade"]. "</td><td style='background-color: #f2f2f2;'>" . $row["count"]. "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "No grades found for Course $courseid, Section $sectionid";
    }
    $conn->close();
}

function listCourseSections($courseid) {
    $conn = connectDB();

    $sql = "SELECT Sections.sectionid, Sections.classroom, Sections.meetingdays, Sections.starttime, Sections.endtime, COUNT(Enrollment.studentid) AS enrollment
            FROM Sections
            LEFT JOIN Enrollment ON Sections.sectionid = Enrollment.secid AND Sections.cid = $courseid
            GROUP BY Sections.sectionid";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table style='border-collapse: collapse; width: 100%;' border='1'><tr><th style='background-color: lightgray;'>Section ID</th><th style='background-color: lightgray;'>Classroom</th><th style='background-color: lightgray;'>Meeting Days</th><th style='background-color: lightgray;'>Time</th><th style='background-color: lightgray;'>Enrollment</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr><td style='background-color: #f2f2f2;'>" . $row["sectionid"]. "</td><td style='background-color: #f2f2f2;'>" . $row["classroom"]. "</td><td style='background-color: #f2f2f2;'>" . $row["meetingdays"]. "</td><td style='background-color: #f2f2f2;'>" . $row["starttime"]. " - " . $row["endtime"]. "</td><td style='background-color: #f2f2f2;'>" . $row["enrollment"]. "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "No sections found for Course $courseid";
    }
    $conn->close();
}

function listStudentCourses($cwid) {
    $conn = connectDB();

    $sql = "SELECT Courses.courseid, Courses.coursetitle, Enrollment.grade
            FROM Courses
            JOIN Enrollment ON Courses.courseid = Enrollment.cid
            WHERE Enrollment.studentid = $cwid";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table style='border-collapse: collapse; width: 100%;' border='1'><tr><th style='background-color: lightgray;'>Course ID</th><th style='background-color: lightgray;'>Course Title</th><th style='background-color: lightgray;'>Grade</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr><td style='background-color: #f2f2f2;'>" . $row["courseid"]. "</td><td style='background-color: #f2f2f2;'>" . $row["coursetitle"]. "</td><td style='background-color: #f2f2f2;'>" . $row["grade"]. "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "No courses found for Student $cwid";
    }
    $conn->close();
}

if (isset($_GET['list_professor_classes'])) {
    $ssn = $_GET['prof_ssn'];
    listProfessorClasses($ssn);
}

if (isset($_GET['count_grades'])) {
    $courseid = $_GET['course_id'];
    $sectionid = $_GET['section_id'];
    countGrades($courseid, $sectionid);
}

if (isset($_GET['list_course_sections'])) {
    $courseid = $_GET['course_id'];
    listCourseSections($courseid);
}

if (isset($_GET['list_student_courses'])) {
    $cwid = $_GET['student_cwid'];
    listStudentCourses($cwid);
}
?>
