<?php

const INSERT_DOCTOR = "INSERT INTO doctor (id,gender,dob,address,degree,specialization,bmdc,experience,institution,workplace,chamber,consultation)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

const GET_DOCTOR_BY_ID = "SELECT a.fullname,a.username,a.email,a.phone,p.gender,p.dob,p.address,p.degree,p.specialization,p.bmdc,p.experience,p.institution,p.workplace,p.chamber,p.consultation
        FROM account a
        JOIN doctor p ON p.id=a.id
        WHERE p.id=?";

const UPDATE_DOCTOR_BY_ID = "UPDATE account a
        JOIN doctor p ON p.id=a.id
        SET a.fullname=?,a.phone=?,p.address=?,p.specialization=?,p.experience=?,p.workplace=?,p.chamber=?,p.consultation=?
        WHERE p.id=?";

const INSERT_AVAILABILITY = "INSERT INTO doctor_availability (doctorid,days,hours)
        VALUES (?,?,?)";

const GET_AVAILABILITY = "SELECT *
        FROM doctor_availability
        WHERE doctorid=?
        ORDER BY id";

const UPDATE_AVAILABILITY = "UPDATE doctor_availability
        SET days=?,hours=?
        WHERE id=? AND doctorid=?
        AND NOT EXISTS (SELECT id
        FROM appointment
        WHERE availabilityid=doctor_availability.id AND (status='Pending' OR (status='Accepted' AND visitdate>=?)))";

const DELETE_AVAILABILITY = "DELETE
        FROM doctor_availability
        WHERE id=? AND doctorid=?
        AND NOT EXISTS (SELECT id
        FROM appointment
        WHERE availabilityid=doctor_availability.id AND (status='Pending' OR (status='Accepted' AND visitdate>=?)))";

const GET_REQUESTS = "SELECT p.*,a.fullname,a.phone
        FROM appointment p
        JOIN account a ON a.id=p.patientid
        WHERE doctorid=? AND (p.status='Pending')
        ORDER BY visitdate,p.id";

const GET_SCHEDULE = "SELECT p.*,a.fullname,a.phone
        FROM appointment p
        JOIN account a ON a.id=p.patientid
        WHERE doctorid=? AND (p.status='Accepted' AND visitdate>=?)
        ORDER BY visitdate,p.id";

const GET_HISTORY = "SELECT p.*,a.fullname,a.phone
        FROM appointment p
        JOIN account a ON a.id=p.patientid
        WHERE doctorid=? AND (p.status IN ('Rejected','Cancelled') OR (p.status='Accepted' AND visitdate<?))
        ORDER BY visitdate,p.id";

const DECIDE_APPOINTMENT = "UPDATE appointment
        SET status=?
        WHERE id=? AND doctorid=? AND status='Pending' AND (?='Rejected' OR visitdate>=?)";
?>
