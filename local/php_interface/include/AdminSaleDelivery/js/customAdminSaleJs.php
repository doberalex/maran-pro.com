<script>
document.addEventListener('DOMContentLoaded', function() {
    let url = window.location.pathname;

    if (url.indexOf("sale_order_view.php") >= 0 || url.indexOf('sale_order_edit.php') >= 0) {
        let reload = sessionStorage.getItem('reload');
        if (reload === 'Y') {
            location.reload();
            sessionStorage.removeItem('reload');
        }
        setTimeout(function () {
            let target = document.querySelector('.deducted-status')
            if (target == null) {
                location.reload();
            }
            let observer = new MutationObserver(function(mutations) {
                for ( let mutation of mutations) {
                    let orderId = parseInt(mutation.target.dataset.jsorderid);
                    let nameClass = mutation.target.className;
                    if (nameClass === '') {
                        let data = new FormData();
                        data.append('SEND_EMAIL', 'Y');
                        data.append('ORDER_ID', orderId);
                        postAjaxSendMail(data);
                    }
                    break;
                }
                });
            let config = {
                attributes: true,
                childList: false,
                subtree: true,
                attributeFilter: ['class']
            };
            observer.observe(target, config);
        }, 1100);

    }

    if (url.indexOf("sale_order_shipment_edit.php") >= 0) {

        let uf_number_q = document.getElementById('UF_NUMBER_Q').value;
        let uf_str_q = document.getElementById('UF_STR_Q').value;
        let uf_number_qq = document.getElementById('UF_NUMBER').getElementsByTagName('option');
        let uf_str_qq = document.getElementById('UF_STR').getElementsByTagName('option');

        for (let i = 0; i < uf_number_qq.length; i++) {
            if (uf_number_qq[i].value === uf_number_q) uf_number_qq[i].selected = true;
        }

        for (let i = 0; i < uf_str_qq.length; i++) {
            if (uf_str_qq[i].value === uf_str_q) uf_str_qq[i].selected = true;
        }

        document.getElementById('order_shipment_edit_info_buttons_div').querySelector('[name=apply]').onclick = function() {
            postAjax();
            sessionStorage.setItem('reload', 'Y');
        };
        document.getElementById('order_shipment_edit_info_buttons_div').querySelector('[name=save]').onclick = function() {
            postAjax();
            sessionStorage.setItem('reload', 'Y');
        };
    }

    function postAjaxSendMail(data) {
        var sendRequest = new XMLHttpRequest();
        sendRequest.open( 'POST', '/local/php_interface/include/AdminSaleDelivery/sendAjax.php', true );
        // trueRequest.setRequestHeader( 'Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8' );
        sendRequest.send(data);
        sendRequest.onload = function() {
            let result = this.response;
            console.log(result);
        };
    }

    function postAjax() {

        let id_hl = document.getElementById('UF_ID_HL').value;
        let uf_number = document.getElementById('UF_NUMBER').value;
        let uf_str = document.getElementById('UF_STR').value;
        let uf_shipping_refference = document.getElementById('UF_SHIPPING_REFERENCE').value;
        let uf_invoice_num = document.getElementById('UF_INVOICE_NUM').value;
        let uf_document_date = document.getElementById('UF_DOCUMENT_DATE').value;
        let uf_shipping_doc = document.getElementById('UF_SHIPPING_DOC');
        let formData = new FormData();

        if (uf_document_date == '') {
            uf_document_date = '00-00-00';
        }

        formData.append('ID_HL', id_hl);
        formData.append('UF_NUMBER', uf_number);
        formData.append('UF_STR', uf_str);
        formData.append('UF_SHIPPING_REFERENCE', uf_shipping_refference);
        formData.append('UF_INVOICE_NUM', uf_invoice_num);
        formData.append('UF_DOCUMENT_DATE', uf_document_date);

        if (uf_shipping_doc.files[0] != undefined && uf_shipping_doc.files[0].type == "application/pdf") {
            formData.append('UF_SHIPPING_DOC', uf_shipping_doc.files[0]);
        }

        var trueRequest = new XMLHttpRequest();
        trueRequest.open( 'POST', '/local/php_interface/include/AdminSaleDelivery/saleAjax.php', true );
        // trueRequest.setRequestHeader( 'Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8' );
        trueRequest.send(formData);
        trueRequest.onload = function() {
            let result = this.response;
            console.log(result);
        };
    }
});
</script>

