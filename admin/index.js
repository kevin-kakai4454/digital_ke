
        const contacts = document.querySelector(".t_body")
        const logout_btn = document.querySelector("#Logout")
        const contact_count = document.querySelector("#allcont");
        const cont = document.querySelector(".cont");
        // console.log(contacts)


        const get_count = function(){
            fetch("http://localhost/digital_ke/admin/v1/rows.php",{
                "method":"POST",
                "headers":{
                    "content-Type": "application/JSON ; charset=utf-8"
                },
                // "body":JSON.stringify(user)
            }).then(res => {
                return res.json();
             }).then(data => {
                console.log(data.message)
                console.log(cont)
                if(data.status === "success" ){
                cont.textContent =`${data.message}`;  
                }else{
                    cont.textContent = "!0";
                }
            })
        }
            get_count()

        logout_btn.addEventListener("click", (ev)=>{
            ev.preventDefault();

        })

        contacts_data = function(card){
        const cad_body = `
                <td>${card.name}</td>
                <td>${card.email}</td>
                <td>${card.service}</td>
                <td>${card.created_at}</td>
            `
            return cad_body;
        }

        const get_contacts = function(){
            fetch("http://localhost/digital_ke/admin/v1/allcontact.php",{
                "method":"POST",
                "headers":{
                    "content-Type": "application/JSON ; charset=utf-8"
                },
                // "body":JSON.stringify(user)
            }).then(res => {
                return res.json();
             }).then(data => {
                console.log(data.data)
                if(data.status === "success" ){
                    data.data.forEach(element => {
                        contacts.innerHTML += contacts_data(element);
                    });
                }else{
                    contacts.innerHTML = `<tr><td colspan="4">No recent contacts.</td></tr>`
                }
            })
        }

        get_contacts();
