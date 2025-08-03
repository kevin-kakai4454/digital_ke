const username = document.querySelector("#username");
        const pass = document.querySelector("#password");
        const submit_btn = document.querySelector("#submit");

        submit_btn.addEventListener("click", (ev)=>{
            ev.preventDefault();
            const user = {
                "email":username.value,
                "pass":pass.value
            }
            if(user.email && user.pass){
                user_fun(user)
            }else{

                console.log("fill all detals");
            }
        })

        user_fun = function(user_data){
            fetch("http://localhost/digital_ke/admin/v1/login.php",{
                "method":"POST",
                "headers":{
                    "content-Type": "application/JSON ; charset=utf-8"
                },
                "body":JSON.stringify(user_data)
            }).then(res => {
                return res.json();
             }).then(data => {
                if(data.status == "success"){
                    console.log(data.data)
                    // localStorage.setItem("admin1", stringify(data.data))
                    window.location.href = "index.html"
                }else{
                    alert(data.message)
                }
        })
        }
