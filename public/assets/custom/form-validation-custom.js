"use strict";

function validateForm(form) {
    let validationName = "";

    $(form)
        .find("input:required, textarea:required, select:required")
        .each(function () {

            let attrType = $(this).attr("type");
            let attrId = $(this).attr("id");

            let attrStatus;

            // if (attrType === "checkbox") {
            //     attrStatus = document.getElementById(attrId).checked;
            // } else if (attrType === "file") {
            //     attrStatus = document.getElementById(attrId).files.length;
            // } else {
            //     attrStatus = document.getElementById(attrId).value;
            // }

            const element = this;

            if (attrType === "checkbox") {
                attrStatus = element.checked;
            } else if (attrType === "file") {
                attrStatus = element.files?.length ?? 0;
            } else {
                attrStatus = element.value;
            }

            if (!attrStatus) {
                let attrValidation = $(this).attr("attr-validation");

                if (typeof attrValidation === "undefined") {
                    attrValidation = attrId;
                }

                if ($(this).attr("type") === "file") {
                    attrValidation = "File";
                }

                validationName = attrValidation;

                return false;
            }
        });

    if (!form.checkValidity() || validationName) {
        warningAlert(validationName);
        return false;
    }

    return true;
};
