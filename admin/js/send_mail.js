    $(document).ready(function() {
            $('#to').select2({
                placeholder: "Select recipients",
                allowClear: true,
                width: '100%'
            });
        });
        document.querySelector('.menu-toggle').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('main').classList.toggle('active');
        });
            // Toastify({
            //     text: "<?php echo htmlspecialchars($_SESSION['form_message']); ?>",
            //     duration: 3000,
            //     gravity: "top",
            //     position: "center",
            //     backgroundColor: "<?php echo $_SESSION['form_status'] == 'success' ? '#d4edda' : '#f8d7da'; ?>",
            //     className: "alert-<?php echo $_SESSION['form_status']; ?>"
            // }).showToast();

        const send_mailbtn = document.querySelector("#send_mail");
        const opt_val = document.querySelector("#myinput");
        const mail_to = document.querySelector("#option");
        const body = document.querySelector("#message");
        const subject = document.querySelector("#subject");
            console.log(opt_val)
        const url_id = new URLSearchParams(window.location.search)
        console.log(url_id.get("email"))
            if(url_id.get("email")){
                opt_val.value = url_id.get("email")
            }

        send_mailbtn.addEventListener("click", (ev)=>{
            ev.preventDefault()
            const mail = {
                "to":mail_to.value,
                "subject":subject.value,
                "message":body.value
            }
            mail_fun(mail)
            // console.log(mail);
        })

        
        mail_fun = function(mail_data){
            fetch("http://localhost/digital_ke/admin/v1/send_mail.php",{
                "method":"POST",
                "headers":{
                    "content-Type": "application/JSON ; charset=utf-8"
                },
                "body":JSON.stringify(mail_data)
            }).then(res => {
                return res.json();
             }).then(data => {
                console.log(data)
                opt_val.value += `<option value="${data.email}">${data.email}</option>`
        })
        }
