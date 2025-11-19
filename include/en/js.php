<script>
    function checkEmailForm(emailInput){
        let pattern=/^(([^<>()[\].,;:\s@"]+(\.[^<>()[\].,;:\s@"]+)*)|(".+"))@(([^<>()[\].,;:\s@"]+\.)+[^<>()[\].,;:\s@"]{2,})$/iu;

        if (pattern.test(emailInput.value)) {
            emailInput.setCustomValidity('');
        } else {
            emailInput.setCustomValidity('invalid email address');
        }
    }
</script>