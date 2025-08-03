document.querySelector('.menu-toggle').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('main').classList.toggle('active');
        });
        const card = document.querySelector(".card-body");
        const url_id = new URLSearchParams(window.location.search)
        console.log(url_id.get("id"))
        const id ={
            "id":url_id.get("id")
        }

        const card_body = function(body){
            card_data = `
                <p><strong>Name:</strong>${body.name}</p>
                <p><strong>Email:</strong>${body.email}</p>
                <p><strong>Phone:</strong> ${body.phone}</p>
                <p><strong>Service:</strong> ${body.service}</p>
                <p><strong>Message:</strong> ${body.message}</p>
                <p><strong>Created At:</strong> ${body.created_at}</p>
                <a href="contact.html" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to Contacts</a>
                <a data-id="${body.id}" class="btn btn-primary"><i class="fas fa-reply"></i> Reply</a>

            `
            return card_data;
        }

        const get_contact = function(id){
            fetch("http://localhost/digital_ke/admin/v1/contact.php",{
                "method":"POST",
                "headers":{
                    "content-Type": "application/JSON ; charset=utf-8"
                },
                "body":JSON.stringify(id)
            }).then(res => {
                return res.json();
             }).then(data => {
                // console.log(data)
                if(data.status == "success"){
                    // console.log(data)
                    card.innerHTML = card_body(data.data) 
                }else{
                    card_body.innerHTML = ` <p>Contact not found.</p>
                                            <a href="contacts.html" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to Contacts</a>`
                }
            })
        }
        get_contact(id)
