function showError(message){
    document.getElementById("formerror").textContent=message;
    document.getElementById("formerror").scrollIntoView({block:"center"});
    return false;
}

function fullNameCheck(){
    let name=document.getElementById("fullname").value.trim();
    if(name.length<3 || name.length>150 || !/^[a-zA-Z ]+$/.test(name)){
        return showError("Use 3 to 150 letters and spaces for your name.");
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
    if(!fullNameCheck() || !contactCheck()){
        return false;
    }
    return patientValidation();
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
        let date=document.getElementById("date").value.trim();
        if(date!="" && !validDate(date)){
            document.getElementById("matches").textContent="Enter a valid date in YYYY-MM-DD format.";
            document.getElementById("results").textContent="";
            return;
        }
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

// Shared checks. PHP uses strlen() to count bytes.
function byteLength(value){
    return new TextEncoder().encode(value).length;
}

function passwordMessage(password) {
    if (password === "") {
        return "Password is required.";
    }
    if (Array.from(password).length < 8) {
        return "Password must contain at least 8 characters.";
    }
    if (byteLength(password) > 72) {
        return "Password is too long. Please use a shorter password.";
    }
    return "";
}

function validDate(value){
    if(!/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/.test(value)){
        return false;
    }
    let date=new Date(value+"T00:00:00Z");
    return !isNaN(date.getTime()) && date.toISOString().slice(0,10)==value;
}

function validNumber(value,limit){
    value=value.trim();
    return /^(0|[1-9][0-9]*)$/.test(value) && Number(value)<=limit;
}

function validDays(form){
    return form.querySelector(".weekday:checked")!=null;
}

function selectedHours(form){
    return form.elements.start_time.value+"-"+form.elements.end_time.value;
}

function validHours(hours){
    let pattern=/^([01][0-9]|2[0-3]):[0-5][0-9]-([01][0-9]|2[0-3]):[0-5][0-9]$/;
    return pattern.test(hours) && hours.slice(0,5)<hours.slice(6);
}

// Each edit form has its own message, even when several records are listed.
function formError(form,message){
    let error=form.querySelector(".validation-message");
    error.textContent=message;
    error.scrollIntoView({block:"center"});
    return false;
}

function accountCheck(form,button){
    if(button && button.name=="delete"){
        return true;
    }
    let fullname=form.elements.fullname.value.trim();
    let phone=form.elements.phone.value.trim();
    if(!/^[A-Za-z ]{3,150}$/.test(fullname)){
        return formError(form,"Use 3 to 150 letters and spaces for the name.");
    }
    if(!/^01[3-9][0-9]{8}$/.test(phone)){
        return formError(form,"Enter an 11-digit Bangladesh mobile number.");
    }
    return true;
}

function profileCheck(form){
    if(!accountCheck(form)){
        return false;
    }
    let fields=form.elements;
    if(byteLength(fields.address.value.trim())<5){
        return formError(form,"Enter your complete address.");
    }
    if(fields.allergy && !["Yes","No"].includes(fields.allergy.value)){
        return formError(form,"Select Yes or No for allergies.");
    }
    if(fields.specialization){
        let subject=fields.specialization.value.trim();
        let workplace=fields.workplace.value.trim();
        if(!subject || byteLength(subject)>150 || !workplace || byteLength(workplace)>150){
            return formError(form,"Enter specialization and workplace, up to 150 bytes each.");
        }
        if(!fields.chamber.value.trim() || !fields.consultation.value){
            return formError(form,"Enter the chamber address and consultation type.");
        }
        if(!validNumber(fields.experience.value,100)){
            return formError(form,"Enter whole years of experience from 0 to 100.");
        }
    }
    if(fields.education){
        let education=fields.education.value.trim();
        if(!education || byteLength(education)>150){
            return formError(form,"Enter education or training, up to 150 bytes.");
        }
        if(!validNumber(fields.experience.value,50)){
            return formError(form,"Enter whole years of experience from 0 to 50.");
        }
    }
    return true;
}

function availabilityCheck(form,button){
    if(button && button.name=="delete"){
        return true;
    }
    if(!validDays(form)){
        return formError(form,"Select at least one day.");
    }
    if(!validHours(selectedHours(form))){
        return formError(form,"Choose both times. The end must be later than the start.");
    }
    return true;
}

function appointmentCheck(form,button){
    if(button && button.name=="cancel"){
        return true;
    }
    let date=form.elements.date;
    if(date){
        let visit=date.value.trim();
        if(!validDate(visit) || visit<=document.body.dataset.today){
            return formError(form,"Enter a future visit date (YYYY-MM-DD).");
        }
        let week=["sunday","monday","tuesday","wednesday","thursday","friday","saturday"];
        let day=week[new Date(visit+"T00:00:00Z").getUTCDay()];
        let days=date.dataset.days.toLowerCase().replace(/\s/g,"").split(",");
        if(!days.includes(day)){
            return formError(form,"Choose an available weekday: "+date.dataset.days);
        }
    }
    let length=byteLength(form.elements.reason.value.trim());
    if(length<3 || length>500){
        return formError(form,"Enter a reason between 3 and 500 bytes.");
    }
    return true;
}

function reportCheck(form,button){
    if(button && button.name=="delete"){
        return true;
    }
    if(form.elements.date){
        let date=form.elements.date.value.trim();
        if(!validDate(date) || date>document.body.dataset.today){
            return formError(form,"Enter a valid report date up to today (YYYY-MM-DD).");
        }
    }
    if(!validNumber(form.elements.cases.value,10000000)){
        return formError(form,"Enter a whole number of cases from 0 to 10000000.");
    }
    if(!form.elements.description.value.trim()){
        return formError(form,"Enter a public description.");
    }
    return true;
}

function articleCheck(form,button){
    if(button && button.name=="delete"){
        return true;
    }
    let heading=form.elements.title.value.trim();
    if(!heading || byteLength(heading)>150){
        return formError(form,"Enter a title up to 150 bytes.");
    }
    if(!form.elements.content.value.trim()){
        return formError(form,"Enter the article content.");
    }
    return true;
}

function dateSearchCheck(form){
    let date=form.elements.date.value.trim();
    if(date!="" && !validDate(date)){
        return formError(form,"Enter a valid date (YYYY-MM-DD).");
    }
    return true;
}

function riskCheck(form){
    if(form.elements.warning.checked){
        return true;
    }
    if(!form.elements.fever.value || !form.elements.water.value){
        return formError(form,"Please answer both questions.");
    }
    return true;
}

function makeAdminCheck(form) {
    let fullname = form.elements.fullname.value.trim();
    let username = form.elements.username.value.trim();
    let nameError = document.getElementById("name-error");
    let usernameError = document.getElementById("username-error");
    nameError.textContent = "";
    usernameError.textContent = "";
    if (!/^[A-Za-z ]{3,150}$/.test(fullname)) {
        nameError.textContent = "Enter 3 to 150 letters and spaces.";
    }
    if (!/^[A-Za-z0-9]{4,60}$/.test(username)) {
        usernameError.textContent = "Use 4 to 60 letters or numbers.";
    }
    let valid = passwordChangeCheck(form);
    return valid && nameError.textContent == "" && usernameError.textContent == "";
}

function passwordChangeCheck(form) {
    let currentError = "";
    if (form.elements.current) {
        if (form.elements.current.value === "") {
            currentError = "Enter your current password.";
        }
        document.getElementById("current-error").textContent = currentError;
    }
    let password = form.elements.password.value;
    let message = passwordMessage(password);
    let confirmError = "";
    if (password !== form.elements.confirm_password.value) {
        confirmError = "Passwords do not match.";
    }
    document.getElementById("password-error").textContent = message;
    document.getElementById("confirm-error").textContent = confirmError;
    return currentError == "" && message == "" && confirmError == "";
}
