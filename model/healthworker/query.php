<?php

const INSERT_HEALTHWORKER = "INSERT INTO healthworker (id,gender,address,designation,organization,workerid,education,experience,division,district,area,question,answer)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";

const GET_HEALTHWORKER_BY_ID = "SELECT a.fullname,a.username,a.email,a.phone,p.gender,p.address,p.designation,p.organization,p.workerid,p.education,p.experience,p.division,p.district,p.area
        FROM account a
        JOIN healthworker p ON p.id=a.id
        WHERE p.id=?";

const UPDATE_HEALTHWORKER_BY_ID = "UPDATE account a
        JOIN healthworker p ON p.id=a.id
        SET a.fullname=?,a.phone=?,p.address=?,p.education=?,p.experience=?
        WHERE p.id=?";

const INSERT_REPORT = "INSERT INTO dengue_report (workerid,division,district,area,reportdate,cases,description) SELECT ?,division,district,area,?,?,?
        FROM healthworker
        WHERE id=?";

const GET_REPORT_BY_ID = "SELECT *
        FROM dengue_report
        WHERE id=? AND workerid=?";

const GET_WORKER_REPORTS = "SELECT *
        FROM dengue_report
        WHERE workerid=? AND (LOCATE(?,description)>0 OR LOCATE(?,area)>0) AND (?='' OR reportdate=?)
        ORDER BY reportdate DESC";

const GET_REPORT_SUMMARY = "SELECT COUNT(*) AS total,COALESCE(SUM(status='Pending'),0) AS waiting,COALESCE(SUM(status='Approved'),0) AS published
        FROM dengue_report
        WHERE workerid=?";

const UPDATE_REPORT = "UPDATE dengue_report
        SET reportdate=?,cases=?,description=?,status='Pending'
        WHERE id=? AND workerid=? AND status!='Approved'";

const DELETE_REPORT = "DELETE
        FROM dengue_report
        WHERE id=? AND workerid=? AND status!='Approved'";
?>
