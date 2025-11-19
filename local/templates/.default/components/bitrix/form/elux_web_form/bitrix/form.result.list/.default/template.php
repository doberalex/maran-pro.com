<script>
    ga('send','event','send_message','click');

    $(document).ready(function () {
        let url = window.location.pathname;
        if (url.indexOf("my_account") >= 0 || url.indexOf("mein_profil") >= 0) {
            document.getElementById('js-load-gif').style.display = 'none';
            document.querySelectorAll('#js-request-proforma a')[0].click();
            setTimeout(function (){
                location.reload();
            },1000);
        }
    });
</script>
<div class="modal__title"><?= GetMessage("FORM_THANKS") ?></div>
