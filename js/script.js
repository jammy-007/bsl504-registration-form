$(function () {
    const $form = $('#registrationForm');
    const $progressBar = $('#progressBar');
    const $progressText = $('#progressText');

    const patterns = {
        name: /^[A-Za-z][A-Za-z\s.]{1,79}$/,
        usn: /^[1-4][A-Z]{2}\d{2}[A-Z]{2,3}\d{3}$/,
        email: /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/,
        phone: /^\d{10}$/
    };

    function setFieldState($el, errorId, message) {
        if (message) {
            $el.removeClass('is-valid').addClass('is-invalid');
            $('#' + errorId).text(message);
            return false;
        }
        $el.removeClass('is-invalid').addClass('is-valid');
        $('#' + errorId).text('');
        return true;
    }

    function setGroupState($group, errorId, message) {
        if (message) {
            $group.addClass('has-error');
            $('#' + errorId).text(message);
            return false;
        }
        $group.removeClass('has-error');
        $('#' + errorId).text('');
        return true;
    }

    const validators = {
        full_name: function () {
            const $el = $('#full_name');
            const val = $.trim($el.val());
            if (!val) return setFieldState($el, 'err_full_name', 'Full Name is required.');
            if (!patterns.name.test(val)) {
                return setFieldState($el, 'err_full_name', 'Enter a valid name (letters and spaces only).');
            }
            return setFieldState($el, 'err_full_name', '');
        },

        usn: function () {
            const $el = $('#usn');
            const val = $.trim($el.val()).toUpperCase();
            $el.val(val);
            if (!val) return setFieldState($el, 'err_usn', 'USN / Student ID is required.');
            if (!patterns.usn.test(val)) {
                return setFieldState($el, 'err_usn', 'Use valid VTU USN format (e.g., 1BO24CS001).');
            }
            return setFieldState($el, 'err_usn', '');
        },

        email: function () {
            const $el = $('#email');
            const val = $.trim($el.val());
            if (!val) return setFieldState($el, 'err_email', 'Email Address is required.');
            if (!patterns.email.test(val)) {
                return setFieldState($el, 'err_email', 'Enter a valid email address.');
            }
            return setFieldState($el, 'err_email', '');
        },

        phone: function () {
            const $el = $('#phone');
            const val = $.trim($el.val());
            if (!val) return setFieldState($el, 'err_phone', 'Phone Number is required.');
            if (!patterns.phone.test(val)) {
                return setFieldState($el, 'err_phone', 'Phone Number must be exactly 10 digits.');
            }
            return setFieldState($el, 'err_phone', '');
        },

        dob: function () {
            const $el = $('#dob');
            const val = $el.val();
            if (!val) return setFieldState($el, 'err_dob', 'Date of Birth is required.');
            const selected = new Date(val + 'T00:00:00');
            const today = new Date();
            if (selected >= today) {
                return setFieldState($el, 'err_dob', 'Date of Birth must be in the past.');
            }
            return setFieldState($el, 'err_dob', '');
        },

        gender: function () {
            const checked = $('input[name="gender"]:checked').length > 0;
            return setGroupState(
                $('#group_gender'),
                'err_gender',
                checked ? '' : 'Please select your gender.'
            );
        },

        department: function () {
            const $el = $('#department');
            return setFieldState(
                $el,
                'err_department',
                $el.val() ? '' : 'Please select your department.'
            );
        },

        semester: function () {
            const $el = $('#semester');
            return setFieldState(
                $el,
                'err_semester',
                $el.val() ? '' : 'Please select your current semester.'
            );
        },

        course_track: function () {
            const $el = $('#course_track');
            return setFieldState(
                $el,
                'err_course_track',
                $el.val() ? '' : 'Please choose a course or track.'
            );
        },

        skills: function () {
            const count = $('input[name="skills[]"]:checked').length;
            return setGroupState(
                $('#group_skills'),
                'err_skills',
                count > 0 ? '' : 'Select at least one technical skill.'
            );
        },

        address: function () {
            const $el = $('#address');
            const val = $.trim($el.val());
            if (!val) return setFieldState($el, 'err_address', 'Residential Address is required.');
            if (val.length < 10) {
                return setFieldState($el, 'err_address', 'Please enter at least 10 characters.');
            }
            return setFieldState($el, 'err_address', '');
        },

        declaration: function () {
            const checked = $('#declaration').is(':checked');
            return setGroupState(
                $('#group_declaration'),
                'err_declaration',
                checked ? '' : 'You must agree to the declaration to submit.'
            );
        }
    };

    function updateProgress() {
        const checks = [
            patterns.name.test($.trim($('#full_name').val())),
            patterns.usn.test($.trim($('#usn').val()).toUpperCase()),
            patterns.email.test($.trim($('#email').val())),
            patterns.phone.test($.trim($('#phone').val())),
            Boolean($('#dob').val()),
            $('input[name="gender"]:checked').length > 0,
            Boolean($('#department').val()),
            Boolean($('#semester').val()),
            Boolean($('#course_track').val()),
            $('input[name="skills[]"]:checked').length > 0,
            $.trim($('#address').val()).length >= 10,
            $('#declaration').is(':checked')
        ];

        const completed = checks.filter(Boolean).length;
        const percent = Math.round((completed / checks.length) * 100);
        $progressBar.css('width', percent + '%');
        $progressText.text(percent + '%');
    }

    // Real-time field validation bindings
    $('#full_name').on('input blur', function () { validators.full_name(); updateProgress(); });
    $('#usn').on('input blur', function () { validators.usn(); updateProgress(); });
    $('#email').on('input blur', function () { validators.email(); updateProgress(); });
    $('#phone').on('input blur', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        validators.phone();
        updateProgress();
    });
    $('#dob').on('change blur', function () { validators.dob(); updateProgress(); });
    $('input[name="gender"]').on('change', function () { validators.gender(); updateProgress(); });
    $('#department').on('change blur', function () { validators.department(); updateProgress(); });
    $('#semester').on('change blur', function () { validators.semester(); updateProgress(); });
    $('#course_track').on('change blur', function () { validators.course_track(); updateProgress(); });
    $('input[name="skills[]"]').on('change', function () { validators.skills(); updateProgress(); });
    $('#address').on('input blur', function () { validators.address(); updateProgress(); });
    $('#declaration').on('change', function () { validators.declaration(); updateProgress(); });

    // Form submission validation
    $form.on('submit', function (e) {
        let allValid = true;
        $.each(validators, function (_key, validateFn) {
            if (!validateFn()) {
                allValid = false;
            }
        });
        updateProgress();

        if (!allValid) {
            e.preventDefault();
            const $firstError = $('.is-invalid, .has-error').first();
            if ($firstError.length) {
                $('html, body').animate(
                    { scrollTop: $firstError.offset().top - 90 },
                    350
                );
                $firstError.find('input, select, textarea').addBack('input, select, textarea').first().trigger('focus');
            }
        }
    });

    // Reset button with confirmation
    $('#resetBtn').on('click', function (e) {
        if (!window.confirm('Are you sure you want to clear all entered details?')) {
            e.preventDefault();
            return;
        }
        setTimeout(function () {
            $form.find('.is-invalid, .is-valid').removeClass('is-invalid is-valid');
            $form.find('.has-error').removeClass('has-error');
            $form.find('.error-msg').text('');
            updateProgress();
        }, 0);
    });

    // Fill Sample Data helper for quick testing & demos
    $('#fillSampleBtn').on('click', function () {
        $('#full_name').val('Aaron D');
        $('#usn').val('1BO24CS001');
        $('#email').val('aaron.d@brindavancollege.edu.in');
        $('#phone').val('9876543210');
        $('#dob').val('2005-05-14');
        $('input[name="gender"][value="Male"]').prop('checked', true);
        $('#department').val('Computer Science & Engineering');
        $('#semester').val('5th Semester');
        $('#course_track').val('Full Stack Web Development');

        $('input[name="skills[]"]').prop('checked', false);
        ['HTML/CSS', 'JavaScript/jQuery', 'PHP', 'SQL', 'Git'].forEach(function (skill) {
            $('input[name="skills[]"][value="' + skill + '"]').prop('checked', true);
        });

        $('#address').val('No. 42, Dwarakanagar, Bagalur Main Road, Yelahanka, Bengaluru - 560063');
        $('#declaration').prop('checked', true);

        $.each(validators, function (_key, validateFn) {
            validateFn();
        });
        updateProgress();
    });

    updateProgress();
});
