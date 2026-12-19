// The PHP controllers also check submitted values before saving.
function dashboardError(field) {
    let form = field.form;
    let value = field.value.trim();
    let bytes = new TextEncoder().encode(value).length;
    let today = document.body.dataset.today;
    let weekdays = ["sunday","monday","tuesday","wednesday","thursday","friday","saturday"];
    let integer = /^(0|[1-9][0-9]*)$/;

    if (new TextEncoder().encode(field.value).length > 5000) {
        return "This entry is too long. Please shorten it.";
    }
    switch (field.name) {
        case "fullname":
            if (!/^[A-Za-z ]{3,150}$/.test(value)) return "Use 3 to 150 letters and spaces.";
            break;
        case "phone":
            if (!/^01[3-9][0-9]{8}$/.test(value)) return "Enter a valid 11-digit Bangladesh phone number.";
            break;
        case "address":
            if (bytes < 5) return "Enter your complete address.";
            break;
        case "experience":
            let limit = form.elements.education ? 50 : 100;
            if (!integer.test(value) || Number(value) > limit) return "Use whole years from 0 to " + limit + ".";
            break;
        case "education":
        case "workplace":
        case "specialization":
            if (!value || value == "0" || bytes > 150) return "Enter a value of up to 150 bytes.";
            break;
        case "description":
        case "chamber":
            if (!value || value == "0") return "Please complete this field.";
            break;
        case "cases":
            if (!integer.test(value) || Number(value) > 10000000) return "Enter a whole number from 0 to 10000000.";
            break;
        case "days":
            let days = value.toLowerCase().split(",");
            if (bytes > 100 || !days.every(day => weekdays.includes(day.trim()))) {
                return "Use full weekday names separated by commas, up to 100 characters.";
            }
            break;
        case "hours":
            let time = /^([01][0-9]|2[0-3]):[0-5][0-9]-([01][0-9]|2[0-3]):[0-5][0-9]$/;
            if (!time.test(value) || value.slice(0,5) >= value.slice(6)) return "Use a time range like 09:00-13:00.";
            break;
        case "date":
            if (!value && form.method == "get") break;
            let date = new Date(value + "T00:00:00Z");
            if (!/^[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}$/.test(value) || isNaN(date) || date.toISOString().slice(0,10) != value) {
                return "Please choose a valid date.";
            }
            if (field.dataset.days) {
                let available = field.dataset.days.toLowerCase().split(",").map(day => day.trim());
                if (value <= today || !available.includes(weekdays[date.getUTCDay()])) {
                    return "Choose a future date on an available weekday.";
                }
            } else if (form.elements.cases && value > today) {
                return "The report date cannot be in the future.";
            }
            break;
        case "reason":
            if (bytes < 3 || bytes > 500) return "Enter a reason between 3 and 500 bytes.";
            break;
        case "allergy":
            if (!["Yes","No"].includes(value)) return "Choose Yes or No.";
            break;
        case "consultation":
            if (!["In-person","Online","Both"].includes(value)) return "Choose a consultation type.";
            break;
        case "water":
            if (!form.elements.warning.checked && (!form.elements.fever.value || !value)) return "Please answer both questions.";
            break;
    }
    return "";
}

function checkDashboardField(field) {
    let message = dashboardError(field);
    let error = field.nextElementSibling;
    if (!error || !error.classList.contains("field-feedback")) {
        if (!message) return true;
        error = document.createElement("span");
        error.className = "field-feedback validation-message";
        error.setAttribute("role", "alert");
        field.after(error);
    }
    error.textContent = message;
    error.hidden = !message;
    return !message;
}

for (let form of document.forms) {
    let fields = form.querySelectorAll("input:not([type=hidden]):not([type=checkbox]):not([type=radio]), textarea, select");
    for (let field of fields) {
        field.addEventListener("input", () => checkDashboardField(field));
        field.addEventListener("change", () => checkDashboardField(field));
    }
    if (form.elements.warning) {
        form.addEventListener("change", () => checkDashboardField(form.elements.water));
    }
    form.addEventListener("submit", function(event) {
        if (event.submitter && ["delete","cancel"].includes(event.submitter.name)) return;
        let firstError = null;
        for (let field of fields) {
            if (!checkDashboardField(field) && !firstError) firstError = field;
        }
        if (firstError) {
            event.preventDefault();
            firstError.focus();
        }
    });
}
