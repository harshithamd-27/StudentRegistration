$(document).ready(function () {
  const $form = $("#registrationForm");
  const $alert = $("#formAlert");
  const $submitBtn = $("#submitBtn");
  const validators = {
    full_name: function (val) {
      const trimmed = val.trim();
      if (!trimmed) return "Full name is required.";
      if (trimmed.length < 2) return "Full name must be at least 2 characters.";
      if (!/^[a-zA-Z\s.'-]+$/.test(trimmed)) {
        return "Full name can only contain letters, spaces, dots, hyphens, and apostrophes.";
      }
      return "";
    },
    email: function (val) {
      const trimmed = val.trim();
      if (!trimmed) return "Email address is required.";
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(trimmed)) {
        return "Please enter a valid email address.";
      }
      return "";
    },
    phone: function (val) {
      const trimmed = val.trim();
      if (!trimmed) return "Mobile number is required.";
      if (!/^\d{10}$/.test(trimmed)) {
        return "Please enter a valid 10-digit mobile number.";
      }
      return "";
    },
    dob: function (val) {
      if (!val) return "Date of birth is required.";
      const birthDate = new Date(val + "T00:00:00");
      const today = new Date();
      today.setHours(0, 0, 0, 0);

      if (Number.isNaN(birthDate.getTime())) return "Invalid date of birth.";
      if (birthDate >= today) return "Date of birth must be in the past.";

      const age = calculateAge(birthDate, today);
      if (age < 12 || age > 100) {
        return "Applicant age must be between 12 and 100 years.";
      }
      return "";
    },
    usn: function (val) {
      const trimmed = val.trim();
      if (!trimmed) return ""; // Optional field
      if (!/^[a-zA-Z0-9-]{3,20}$/.test(trimmed)) {
        return "USN / Roll Number should be 3-20 alphanumeric characters.";
      }
      return "";
    },
    program: function (val) {
      return val ? "" : "Please select a program.";
    },
    department: function (val) {
      return val ? "" : "Please select a department.";
    },
    semester: function (val) {
      return val ? "" : "Please select a semester.";
    },
    percentage: function (val) {
      const trimmed = val.trim();
      if (!trimmed) return "Previous qualifying score is required.";
      const match = trimmed.match(/^(\d+(?:\.\d{1,2})?)\s*(%|cgpa)?$/i);
      if (!match) {
        return "Enter a valid percentage (e.g., 85.5%) or CGPA (e.g., 7.7 CGPA).";
      }
      const num = Number(match[1]);
      const unit = (match[2] || "").toLowerCase();
      if (unit === "cgpa") {
        if (num < 0 || num > 10) return "CGPA must be between 0 and 10.";
      } else {
        if (num < 0 || num > 100) return "Percentage must be between 0 and 100.";
      }
      return "";
    },
    address: function (val) {
      const trimmed = val.trim();
      if (!trimmed) return "Street address is required.";
      if (trimmed.length < 5) return "Please enter a complete street address (at least 5 characters).";
      return "";
    },
    city: function (val) {
      const trimmed = val.trim();
      if (!trimmed) return "City is required.";
      if (trimmed.length < 2) return "Please enter a valid city name.";
      return "";
    },
    state: function (val) {
      const trimmed = val.trim();
      if (!trimmed) return "State is required.";
      if (trimmed.length < 2) return "Please enter a valid state name.";
      return "";
    },
    pincode: function (val) {
      const trimmed = val.trim();
      if (!trimmed) return "PIN / ZIP code is required.";
      if (!/^\d{6}$/.test(trimmed)) {
        return "Please enter a valid 6-digit PIN code.";
      }
      return "";
    }
  };
  function calculateAge(birthDate, referenceDate) {
    let age = referenceDate.getFullYear() - birthDate.getFullYear();
    const monthDiff = referenceDate.getMonth() - birthDate.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && referenceDate.getDate() < birthDate.getDate())) {
      age--;
    }
    return age;
  }
  function showFieldError(fieldName, message) {
    const $field = $("#" + fieldName);
    const $err = $("#err-" + fieldName);
    if (message) {
      $field.removeClass("is-valid").addClass("is-invalid");
      $err.text(message).slideDown(150);
      return false;
    }
    $field.removeClass("is-invalid");
    if ($field.val() && $field.val().trim() !== "") {
      $field.addClass("is-valid");
    }
    $err.slideUp(120, function () {
      $(this).text("");
    });
    return true;
  }
  function validateGender() {
    const selected = $('input[name="gender"]:checked').val();
    const $err = $("#err-gender");
    if (!selected) {
      $err.text("Please select your gender.").slideDown(150);
      return false;
    }
    $err.slideUp(120, function () {
      $(this).text("");
    });
    return true;
  }
  function validateDeclaration() {
    const isChecked = $("#declaration").is(":checked");
    const $err = $("#err-declaration");
    if (!isChecked) {
      $err.text("You must agree to the declaration before submitting.").slideDown(150);
      return false;
    }
    $err.slideUp(120, function () {
      $(this).text("");
    });
    return true;
  }
  function updateAgePreview() {
    const dobVal = $("#dob").val();
    const $preview = $("#agePreview");
    if (!dobVal) {
      $preview.text("");
      return;
    }
    const birthDate = new Date(dobVal + "T00:00:00");
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    if (!Number.isNaN(birthDate.getTime()) && birthDate < today) {
      const age = calculateAge(birthDate, today);
      $preview.text("Calculated Age: " + age + " years");
    } else {
      $preview.text("");
    }
  }
  function updateProgress() {
    const requiredTextFields = [
      "full_name",
      "email",
      "phone",
      "dob",
      "program",
      "department",
      "semester",
      "percentage",
      "address",
      "city",
      "state",
      "pincode"
    ];
    let completed = 0;
    const total = requiredTextFields.length + 2; 
    requiredTextFields.forEach(function (name) {
      const val = $("#" + name).val();
      if (val && val.trim() !== "" && validators[name](val) === "") {
        completed++;
      }
    });
    if ($('input[name="gender"]:checked').length > 0) completed++;
    if ($("#declaration").is(":checked")) completed++;
    const percent = Math.round((completed / total) * 100);
    $("#progressFill").css("width", percent + "%");
    $("#progressPercent").text(percent + "%");
  }
  Object.keys(validators).forEach(function (fieldName) {
    $("#" + fieldName).on("blur change", function () {
      const msg = validators[fieldName]($(this).val());
      showFieldError(fieldName, msg);
      if (fieldName === "dob") {
        updateAgePreview();
      }
      updateProgress();
    });
    $("#" + fieldName).on("input", function () {
      const $el = $(this);
      const msg = validators[fieldName]($el.val());
      if ($el.hasClass("is-invalid") || msg === "") {
        showFieldError(fieldName, msg);
      }
      if (fieldName === "dob") {
        updateAgePreview();
      }
      updateProgress();
    });
  });
  $("#address").on("input", function () {
    const len = $(this).val().length;
    $("#addressCount").text(len + " / 250");
  });
  $('input[name="gender"]').on("change", function () {
    $('#genderGroup .pill-option').removeClass("selected");
    $(this).closest(".pill-option").addClass("selected");
    validateGender();
    updateProgress();
  });
  $('input[name="skills[]"]').on("change", function () {
    $(this).closest(".pill-option").toggleClass("selected", $(this).is(":checked"));
  });
    $("#declaration").on("change", function () {
    validateDeclaration();
    updateProgress();
  });
  $("#phone, #pincode").on("input", function () {
    const cleaned = $(this).val().replace(/\D/g, "");
    if ($(this).val() !== cleaned) {
      $(this).val(cleaned);
    }
  });
  $form.on("submit", function (e) {
    let isFormValid = true;
    let firstInvalidEl = null;
    Object.keys(validators).forEach(function (fieldName) {
      const $el = $("#" + fieldName);
      const msg = validators[fieldName]($el.val());
      const ok = showFieldError(fieldName, msg);
      if (!ok) {
        isFormValid = false;
        if (!firstInvalidEl) firstInvalidEl = $el;
      }
    });
    if (!validateGender()) {
      isFormValid = false;
      if (!firstInvalidEl) firstInvalidEl = $("#genderGroup");
    }
    if (!validateDeclaration()) {
      isFormValid = false;
      if (!firstInvalidEl) firstInvalidEl = $("#declaration");
    }
    if (!isFormValid) {
      e.preventDefault();
      $alert
        .text("Please review and fix the highlighted fields before submitting your application.")
        .slideDown(200);
      if (firstInvalidEl) {
        $("html, body").animate(
          { scrollTop: firstInvalidEl.offset().top - 90 },
          350
        );
      }
      return false;
    }
     $alert.slideUp(120);
    $submitBtn.prop("disabled", true).text("Submitting Application...");
    return true;
  });
  $form.on("reset", function () {
    setTimeout(function () {
      $form.find(".is-valid, .is-invalid").removeClass("is-valid is-invalid");
      $form.find(".error-message").hide().text("");
      $(".pill-option").removeClass("selected");
      $("#agePreview").text("");
      $("#addressCount").text("0 / 250");
      $alert.hide().text("");
      $submitBtn.prop("disabled", false).text("Submit Application");
      updateProgress();
    }, 0);
  });
  updateProgress();
});
