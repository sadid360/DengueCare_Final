<?php
include_once __DIR__ . "/patient/query.php";
include_once __DIR__ . "/doctor/query.php";
include_once __DIR__ . "/healthworker/query.php";

class mydb
{
    function openConn()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn = new mysqli("127.0.0.1", "root", "", "denguecare");
        $conn->set_charset("utf8mb4");
        return $conn;
    }

    function insertUser($conn, $table, $fullname, $phone, $email, $username, $password, $role, $status)
    {
        if ($table != "account") {
            return false;
        }
        $sql = "INSERT INTO account (fullname,phone,email,username,password,role,status)
        VALUES (?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $fullname, $phone, $email, $username, $password, $role, $status);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function getLogin($conn, $table, $username)
    {
        if ($table != "account") {
            return false;
        }
        $sql = "SELECT a.*
        FROM account a
        WHERE a.username=? OR a.email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getUserByID($conn, $table, $id)
    {
        if ($table != "account") {
            return false;
        }
        $sql = "SELECT a.id,a.fullname,a.phone,a.email,a.username,a.role,a.status
        FROM account a
        WHERE a.id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getInformation($conn, $table)
    {
        if ($table != "dengue_information") {
            return false;
        }
        $sql = "SELECT *
        FROM dengue_information
        ORDER BY id";
        return $conn->query($sql);
    }

    function searchReports($conn, $table, $district, $area, $date)
    {
        if ($table != "dengue_report") {
            return false;
        }
        $sql = "SELECT division,district,area,reportdate,cases,description
        FROM dengue_report
        WHERE LOCATE(?,district)>0 AND LOCATE(?,area)>0 AND (?='' OR reportdate=?)
        ORDER BY reportdate DESC,id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $district, $area, $date, $date);
        $stmt->execute();
        return $stmt->get_result();
    }

    function searchDoctors($conn, $table, $key)
    {
        if ($table != "doctor") {
            return false;
        }
        $sql = "SELECT v.id,a.fullname,d.specialization,d.workplace,d.chamber,v.days,v.hours
        FROM doctor d
        JOIN account a ON a.id=d.id
        JOIN doctor_availability v ON v.doctorid=d.id
        WHERE a.status='Approved' AND (LOCATE(?,a.fullname)>0 OR LOCATE(?,d.specialization)>0 OR LOCATE(?,d.workplace)>0)
        ORDER BY a.fullname,v.id";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $key, $key, $key);
        $stmt->execute();
        return $stmt->get_result();
    }

    function insertPatient($conn, $table, $id, $gender, $dob, $address, $allergy, $allergy_details, $medical_history, $previous_medication, $current_medication)
    {
        if ($table != "patient") {
            return false;
        }
        $sql = INSERT_PATIENT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssssss", $id, $gender, $dob, $address, $allergy, $allergy_details, $medical_history, $previous_medication, $current_medication);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function getPatientByID($conn, $table, $id)
    {
        if ($table != "patient") {
            return false;
        }
        $sql = GET_PATIENT_BY_ID;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updatePatientByID($conn, $table, $fullname, $phone, $address, $allergy, $allergy_details, $medical_history, $previous_medication, $current_medication, $id)
    {
        if ($table != "patient") {
            return false;
        }
        $sql = UPDATE_PATIENT_BY_ID;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssi", $fullname, $phone, $address, $allergy, $allergy_details, $medical_history, $previous_medication, $current_medication, $id);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function insertDoctor($conn, $table, $id, $gender, $dob, $address, $degree, $specialization, $bmdc, $experience, $institution, $workplace, $chamber, $consultation)
    {
        if ($table != "doctor") {
            return false;
        }
        $sql = INSERT_DOCTOR;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssssssss", $id, $gender, $dob, $address, $degree, $specialization, $bmdc, $experience, $institution, $workplace, $chamber, $consultation);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function getDoctorByID($conn, $table, $id)
    {
        if ($table != "doctor") {
            return false;
        }
        $sql = GET_DOCTOR_BY_ID;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateDoctorByID($conn, $table, $fullname, $phone, $address, $specialization, $experience, $workplace, $chamber, $consultation, $id)
    {
        if ($table != "doctor") {
            return false;
        }
        $sql = UPDATE_DOCTOR_BY_ID;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssi", $fullname, $phone, $address, $specialization, $experience, $workplace, $chamber, $consultation, $id);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function insertHealthworker($conn, $table, $id, $gender, $address, $designation, $organization, $workerid, $education, $experience, $division, $district, $area, $question, $answer)
    {
        if ($table != "healthworker") {
            return false;
        }
        $sql = INSERT_HEALTHWORKER;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssssssssss", $id, $gender, $address, $designation, $organization, $workerid, $education, $experience, $division, $district, $area, $question, $answer);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function getHealthworkerByID($conn, $table, $id)
    {
        if ($table != "healthworker") {
            return false;
        }
        $sql = GET_HEALTHWORKER_BY_ID;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateHealthworkerByID($conn, $table, $fullname, $phone, $address, $education, $experience, $id)
    {
        if ($table != "healthworker") {
            return false;
        }
        $sql = UPDATE_HEALTHWORKER_BY_ID;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $fullname, $phone, $address, $education, $experience, $id);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function insertAssessment($conn, $table, $id, $indication)
    {
        if ($table != "risk_assessment") {
            return false;
        }
        $sql = INSERT_ASSESSMENT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $id, $indication);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function getAssessments($conn, $table, $id)
    {
        if ($table != "risk_assessment") {
            return false;
        }
        $sql = GET_ASSESSMENTS;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function deleteAssessment($conn, $table, $id, $patientid)
    {
        if ($table != "risk_assessment") {
            return false;
        }
        $sql = DELETE_ASSESSMENT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id, $patientid);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function getSlot($conn, $table, $id)
    {
        if ($table != "doctor_availability") {
            return false;
        }
        $sql = GET_SLOT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function insertAppointment($conn, $table, $patientid, $date, $reason, $slot, $days, $hours)
    {
        if ($table != "appointment") {
            return false;
        }
        $sql = INSERT_APPOINTMENT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ississis", $patientid, $date, $reason, $slot, $days, $hours, $patientid, $date);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function getPatientAppointments($conn, $table, $id)
    {
        if ($table != "appointment") {
            return false;
        }
        $sql = GET_PATIENT_APPOINTMENTS;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function editAppointment($conn, $table, $reason, $id, $patientid)
    {
        if ($table != "appointment") {
            return false;
        }
        $sql = EDIT_APPOINTMENT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $reason, $id, $patientid);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function cancelAppointment($conn, $table, $id, $patientid)
    {
        if ($table != "appointment") {
            return false;
        }
        $sql = CANCEL_APPOINTMENT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id, $patientid);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function insertAvailability($conn, $table, $doctorid, $days, $hours)
    {
        if ($table != "doctor_availability") {
            return false;
        }
        $sql = INSERT_AVAILABILITY;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $doctorid, $days, $hours);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function getAvailability($conn, $table, $id)
    {
        if ($table != "doctor_availability") {
            return false;
        }
        $sql = GET_AVAILABILITY;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateAvailability($conn, $table, $days, $hours, $id, $doctorid, $today)
    {
        if ($table != "doctor_availability") {
            return false;
        }
        $sql = UPDATE_AVAILABILITY;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiis", $days, $hours, $id, $doctorid, $today);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function deleteAvailability($conn, $table, $id, $doctorid, $today)
    {
        if ($table != "doctor_availability") {
            return false;
        }
        $sql = DELETE_AVAILABILITY;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iis", $id, $doctorid, $today);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function getRequests($conn, $table, $id)
    {
        if ($table != "appointment") {
            return false;
        }
        $sql = GET_REQUESTS;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getSchedule($conn, $table, $id, $today)
    {
        if ($table != "appointment") {
            return false;
        }
        $sql = GET_SCHEDULE;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $id, $today);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getHistory($conn, $table, $id, $today)
    {
        if ($table != "appointment") {
            return false;
        }
        $sql = GET_HISTORY;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $id, $today);
        $stmt->execute();
        return $stmt->get_result();
    }

    function decideAppointment($conn, $table, $status, $id, $doctorid, $today)
    {
        if ($table != "appointment") {
            return false;
        }
        $sql = DECIDE_APPOINTMENT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiss", $status, $id, $doctorid, $status, $today);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function insertReport($conn, $table, $id, $date, $cases, $description)
    {
        if ($table != "dengue_report") {
            return false;
        }
        $sql = INSERT_REPORT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isisi", $id, $date, $cases, $description, $id);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function getReportByID($conn, $table, $id, $workerid)
    {
        if ($table != "dengue_report") {
            return false;
        }
        $sql = GET_REPORT_BY_ID;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id, $workerid);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getWorkerReports($conn, $table, $id, $key, $date)
    {
        if ($table != "dengue_report") {
            return false;
        }
        $sql = GET_WORKER_REPORTS;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $id, $key, $key, $date, $date);
        $stmt->execute();
        return $stmt->get_result();
    }

    function getReportSummary($conn, $table, $id)
    {
        if ($table != "dengue_report") {
            return false;
        }
        $sql = GET_REPORT_SUMMARY;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    function updateReport($conn, $table, $date, $cases, $description, $id, $workerid)
    {
        if ($table != "dengue_report") {
            return false;
        }
        $sql = UPDATE_REPORT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisii", $date, $cases, $description, $id, $workerid);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function deleteReport($conn, $table, $id, $workerid)
    {
        if ($table != "dengue_report") {
            return false;
        }
        $sql = DELETE_REPORT;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id, $workerid);
        $stmt->execute();
        return $stmt->affected_rows == 1;
    }

    function closeConn($conn)
    {
        $conn->close();
    }
}
?>
