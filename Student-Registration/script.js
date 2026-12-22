$(document).ready(function () {
    const form = $("#registrationForm");

    function setError(fieldId, message) {
        $("#" + fieldId).text(message);
        const field = fieldId.replace("Error", "");
        $("#" + field).addClass("invalid");
    }

    function clearError(fieldId) {
        $("#" + fieldId).text("");
        const field = fieldId.replace("Error", "");
        $("#" + field).removeClass("invalid");
    }

    function validateFullName() {
        const value = $.trim($("#fullName").val());
        if (!value) {
            setError("fullNameError", "Please enter your full name.");
            return false;
        }
        if (value.length < 3) {
            setError("fullNameError", "Full name must be at least 3 characters.");
            return false;
        }
        clearError("fullNameError");
        return true;
    }

    function validateStudentId() {
        const value = $.trim($("#studentId").val());
        if (!value) {
            setError("studentIdError", "Please enter your Student ID / USN.");
            return false;
        }
        clearError("studentIdError");
        return true;
    }

    function validateEmail() {
        const value = $.trim($("#email").val());
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        if (!value) {
            setError("emailError", "Please enter your email address.");
            return false;
        }
        if (!emailPattern.test(value)) {
            setError("emailError", "Please enter a valid email address.");
            return false;
        }
        clearError("emailError");
        return true;
    }

    function validatePhone() {
        const value = $.trim($("#phone").val());
        // Indian mobile numbers start with 6, 7, 8 or 9.
        const phonePattern = /^[6-9]\d{9}$/;
        if (!value) {
            setError("phoneError", "Please enter your phone number.");
            return false;
        }
        if (!phonePattern.test(value)) {
            setError("phoneError", "Enter a valid 10-digit Indian mobile number.");
            return false;
        }
        clearError("phoneError");
        return true;
    }

    function validateSelect(id, errorId, message) {
        if (!$("#" + id).val()) {
            setError(errorId, message);
            return false;
        }
        clearError(errorId);
        return true;
    }

    function validateGender() {
        if (!$("input[name='gender']:checked").length) {
            $("#genderError").text("Please select your gender.");
            return false;
        }
        $("#genderError").text("");
        return true;
    }

    function validateAddress() {
        const value = $.trim($("#address").val());
        if (!value) {
            setError("addressError", "Please enter your address.");
            return false;
        }
        if (value.length < 10) {
            setError("addressError", "Address must be at least 10 characters.");
            return false;
        }
        clearError("addressError");
        return true;
    }

    $("#fullName").on("blur", validateFullName);
    $("#studentId").on("blur", validateStudentId);
    $("#email").on("blur", validateEmail);
    $("#phone").on("input", function () {
        $(this).val($(this).val().replace(/\D/g, "").slice(0, 10));
    }).on("blur", validatePhone);
    $("#department").on("change", function () {
        validateSelect("department", "departmentError", "Please select a department.");
    });
    $("#semester").on("change", function () {
        validateSelect("semester", "semesterError", "Please select a semester.");
    });
    $("input[name='gender']").on("change", validateGender);
    $("#address").on("blur", validateAddress);

    form.on("submit", function (event) {
        const valid =
            validateFullName() &
            validateStudentId() &
            validateEmail() &
            validatePhone() &
            validateSelect("department", "departmentError", "Please select a department.") &
            validateSelect("semester", "semesterError", "Please select a semester.") &
            validateGender() &
            validateAddress();

        if (!valid) {
            event.preventDefault();
            $(".invalid").first().focus();
        }
    });

    $("#clearButton").on("click", function () {
        setTimeout(function () {
            $(".error").text("");
            $(".invalid").removeClass("invalid");
        }, 0);
    });
});
