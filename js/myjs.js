function showError(message){
    document.getElementById("formerror").textContent=message;
    document.getElementById("formerror").scrollIntoView();
    return false;
}

function fullNameCheck(){
    let name=document.getElementById("fullname").value.trim();
    if(name.length<3 || !/^[a-zA-Z ]+$/.test(name)){
        return showError("Enter your name with at least three letters.");
    }
    return true;
}

function contactCheck(){
    let phone=document.getElementById("phone").value.trim();
    let email=document.getElementById("email").value.trim();
    if(!/^01[3-9][0-9]{8}$/.test(phone)){
        return showError("Enter an 11-digit Bangladesh mobile number.");
    }
    if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){
        return showError("Enter a valid email.");
    }
    return true;
}

function myVal(){
    document.getElementById("formerror").textContent="";
    if(document.getElementById("loginForm")){
        return loginValidation();
    }
    if(document.getElementById("doctorForm")){
        return doctorValidation();
    }
    if(document.getElementById("workerid")){
        return nameCheck() && genderCheck() && emailCheck() && phoneCheck() && addressCheck() &&
            designationCheck() && organizationCheck() && workeridCheck() &&
            educationCheck() && experienceCheck() && divisionCheck() && districtCheck() &&
            areaCheck() && usernameCheck() && passwordCheck() && confirmCheck() &&
            questionCheck() && answerCheck() && agreeCheck();
    }
    return true;
}

function clearErrors(){
    let errors=document.getElementsByClassName("validation-message");
    for(let i=0;i<errors.length;i++){
        errors[i].textContent="";
    }
    if(document.getElementById("workerid")){
        clearMessages();
        document.getElementById("addresserror").textContent="";
    }
}

var lastSearch=0;
function loaddata(){
    var xttp=new XMLHttpRequest();
    let request=++lastSearch;
    let doctors=document.getElementById("key")!=null;
    let url="../../control/common/";
    let fields;
    if(doctors){
        fields=["fullname","specialization","workplace","chamber","days","hours"];
        url+="searchdoctors_control.php?key="+encodeURIComponent(document.getElementById("key").value);
    }else{
        fields=["division","district","area","reportdate","cases","description"];
        url+="searchreports_control.php?district="+encodeURIComponent(document.getElementById("district").value);
        url+="&area="+encodeURIComponent(document.getElementById("area").value);
        url+="&date="+encodeURIComponent(document.getElementById("date").value);
    }
    xttp.onreadystatechange = function() {
        if(this.readyState==4 && request==lastSearch){
            let matches=document.getElementById("matches");
            let table=document.getElementById("results");
            table.textContent="";
            matches.textContent="Search unavailable. Please try again.";
            if(this.status==200){
                let jsonobj;
                try {
                    jsonobj=JSON.parse(this.responseText);
                } catch(error){
                    return;
                }
                if(jsonobj.error){
                    matches.textContent=jsonobj.error;
                    return;
                }
                matches.textContent=jsonobj.rows.length+" results";
                for(let i=0;i<jsonobj.rows.length;i++){
                    let row=table.insertRow();
                    let data=jsonobj.rows[i];
                    for(let j=0;j<fields.length;j++){
                        row.insertCell().textContent=data[fields[j]];
                    }
                    if(doctors){
                        let link=document.createElement("a");
                        link.href="../../Login/View/login.php";
                        link.textContent="Patient login";
                        if(jsonobj.patient){
                            link.href="../patient/appointment.php?id="+encodeURIComponent(data.id);
                            link.textContent="Request visit";
                        }
                        row.insertCell().appendChild(link);
                    }
                }
            }
        }
    };
    xttp.open("GET",url,true);
    xttp.send();
}
