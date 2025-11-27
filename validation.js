document.addEventListener('DOMContentLoaded', function() {
    // --- Registration Form Live Validation ---
    const registrationForm = document.getElementById('registrationForm');
    if (registrationForm) {
        const usernameInput = document.getElementById('username');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');

        const usernameError = document.getElementById('usernameError');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');
        const confirmPasswordError = document.getElementById('confirmPasswordError');

        function validateUsername() {
            if (usernameInput.value.trim() === '') {
                usernameError.textContent = 'Username is required.';
                usernameError.style.display = 'block';
                return false;
            } else if (usernameInput.value.trim().length < 3) {
                usernameError.textContent = 'Username must be at least 3 characters long.';
                usernameError.style.display = 'block';
                return false;
            }
            usernameError.style.display = 'none';
            return true;
        }

        function validateEmail() {
            if (emailInput.value.trim() === '') {
                emailError.textContent = 'Email is required.';
                emailError.style.display = 'block';
                return false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
                emailError.textContent = 'Please enter a valid email address.';
                emailError.style.display = 'block';
                return false;
            }
            emailError.style.display = 'none';
            return true;
        }

        function validatePassword() {
            if (passwordInput.value.trim() === '') {
                passwordError.textContent = 'Password is required.';
                passwordError.style.display = 'block';
                return false;
            } else if (passwordInput.value.trim().length < 8) {
                passwordError.textContent = 'Password must be at least 8 characters long.';
                passwordError.style.display = 'block';
                return false;
            }
            passwordError.style.display = 'none';
            return true;
        }

        function validateConfirmPassword() {
            if (confirmPasswordInput.value.trim() === '') {
                confirmPasswordError.textContent = 'Please confirm your password.';
                confirmPasswordError.style.display = 'block';
                return false;
            } else if (passwordInput.value !== confirmPasswordInput.value) {
                confirmPasswordError.textContent = 'Passwords do not match.';
                confirmPasswordError.style.display = 'block';
                return false;
            }
            confirmPasswordError.style.display = 'none';
            return true;
        }

        // Add event listeners for live feedback on each input field
        usernameInput.addEventListener('input', validateUsername);
        emailInput.addEventListener('input', validateEmail);
        passwordInput.addEventListener('input', function() {
            validatePassword();
            validateConfirmPassword(); // Also check confirm password when password changes
        });
        confirmPasswordInput.addEventListener('input', validateConfirmPassword);


        // Final validation on form submit
        registrationForm.addEventListener('submit', function(event) {
            const isUsernameValid = validateUsername();
            const isEmailValid = validateEmail();
            const isPasswordValid = validatePassword();
            const isConfirmPasswordValid = validateConfirmPassword();

            if (!isUsernameValid || !isEmailValid || !isPasswordValid || !isConfirmPasswordValid) {
                event.preventDefault(); // Stop form submission if any validation fails
            }
        });
    }

    // --- Contact Form Live Validation ---
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const subjectInput = document.getElementById('subject');
        const messageInput = document.getElementById('message');

        const nameError = document.getElementById('nameError');
        const emailError = document.getElementById('emailError');
        const subjectError = document.getElementById('subjectError');
        const messageError = document.getElementById('messageError');

        function validateContactName() {
            if (nameInput.value.trim() === '') {
                nameError.textContent = 'Your name is required.';
                nameError.style.display = 'block';
                return false;
            }
            nameError.style.display = 'none';
            return true;
        }

        function validateContactEmail() {
            if (emailInput.value.trim() === '') {
                emailError.textContent = 'Your email is required.';
                emailError.style.display = 'block';
                return false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
                emailError.textContent = 'Please enter a valid email address.';
                emailError.style.display = 'block';
                return false;
            }
            emailError.style.display = 'none';
            return true;
        }

        function validateSubject() {
            if (subjectInput.value.trim() === '') {
                subjectError.textContent = 'Subject is required.';
                subjectError.style.display = 'block';
                return false;
            }
            subjectError.style.display = 'none';
            return true;
        }

        function validateContactMessage() {
            if (messageInput.value.trim() === '') {
                messageError.textContent = 'Message is required.';
                messageError.style.display = 'block';
                return false;
            }
            messageError.style.display = 'none';
            return true;
        }

        // Add event listeners for live feedback on each input field
        nameInput.addEventListener('input', validateContactName);
        emailInput.addEventListener('input', validateContactEmail);
        subjectInput.addEventListener('input', validateSubject);
        messageInput.addEventListener('input', validateContactMessage);

        // Final validation on form submit
        contactForm.addEventListener('submit', function(event) {
            const isNameValid = validateContactName();
            const isEmailValid = validateContactEmail();
            const isSubjectValid = validateSubject();
            const isMessageValid = validateContactMessage();

            if (!isNameValid || !isEmailValid || !isSubjectValid || !isMessageValid) {
                event.preventDefault(); // Stop form submission if any validation fails
            }
        });
    }

    // --- Adoption Request Form Live Validation ---
    const adoptionRequestForm = document.getElementById('adoptionRequestForm');
    if (adoptionRequestForm) {
        const applicantNameInput = document.getElementById('applicant_name');
        const applicantEmailInput = document.getElementById('applicant_email');
        const applicantPhoneInput = document.getElementById('applicant_phone');
        const adoptionMessageInput = document.getElementById('message');

        const applicantNameError = document.getElementById('nameError');
        const applicantEmailError = document.getElementById('emailError');
        const applicantPhoneError = document.getElementById('phoneError');
        const adoptionMessageError = document.getElementById('messageError');

        function validateApplicantName() {
            if (applicantNameInput.value.trim() === '') {
                applicantNameError.textContent = 'Your full name is required.';
                applicantNameError.style.display = 'block';
                return false;
            }
            applicantNameError.style.display = 'none';
            return true;
        }

        function validateApplicantEmail() {
            if (applicantEmailInput.value.trim() === '') {
                applicantEmailError.textContent = 'Your email is required.';
                applicantEmailError.style.display = 'block';
                return false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(applicantEmailInput.value.trim())) {
                applicantEmailError.textContent = 'Please enter a valid email address.';
                applicantEmailError.style.display = 'block';
                return false;
            }
            applicantEmailError.style.display = 'none';
            return true;
        }

        function validateApplicantPhone() {
            const phoneNumber = applicantPhoneInput.value.trim();
            const rwandaPhoneRegex = /^07[8-9][0-9]{7}$/;
            
            if (phoneNumber === '') {
                applicantPhoneError.textContent = 'Your phone number is required.';
                applicantPhoneError.style.display = 'block';
                return false;
            } else if (!rwandaPhoneRegex.test(phoneNumber)) {
                applicantPhoneError.textContent = 'Please enter a valid Rwandan phone number (e.g., 078xxxxxxx).';
                applicantPhoneError.style.display = 'block';
                return false;
            }
            applicantPhoneError.style.display = 'none';
            return true;
        }

        function validateAdoptionMessage() {
            if (adoptionMessageInput.value.trim() === '') {
                adoptionMessageError.textContent = 'Please tell us why you want to adopt this pet.';
                adoptionMessageError.style.display = 'block';
                return false;
            }
            adoptionMessageError.style.display = 'none';
            return true;
        }

        // Add event listeners for live feedback on each input field
        applicantNameInput.addEventListener('input', validateApplicantName);
        applicantEmailInput.addEventListener('input', validateApplicantEmail);
        applicantPhoneInput.addEventListener('input', validateApplicantPhone);
        adoptionMessageInput.addEventListener('input', validateAdoptionMessage);

        // Final validation on form submit
        adoptionRequestForm.addEventListener('submit', function(event) {
            const isNameValid = validateApplicantName();
            const isEmailValid = validateApplicantEmail();
            const isPhoneValid = validateApplicantPhone();
            const isMessageValid = validateAdoptionMessage();

            if (!isNameValid || !isEmailValid || !isPhoneValid || !isMessageValid) {
                event.preventDefault(); // Stop form submission if any validation fails
            }
        });
    }
});