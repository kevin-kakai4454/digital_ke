        function sendEmailToSelected() {
            const selected = [];
            document.querySelectorAll('input[name="selected[]"]:checked').forEach(checkbox => {
                selected.push(encodeURIComponent(checkbox.dataset.email));
            });
            if (selected.length > 0) {
                window.location.href = 'send-email.php?to=' + selected.join(',');
            } else {
                alert('Please select at least one contact');
            }
        }
        document.getElementById('select_all').addEventListener('click', function() {
            document.querySelectorAll('input[name="selected[]"]').forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
        document.getElementById('submit-form').addEventListener('submit', function() {
            const selected = [];
            document.querySelectorAll('input[name="selected[]"]:checked').forEach(checkbox => {
                selected.push(checkbox.value);
            });
            document.getElementById('selected_ids').value = selected.join(',');
        });
        document.querySelector('.menu-toggle').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('main').classList.toggle('active');
        });
        const contacts = document.querySelector(".recents");
        const available_contacts = document.querySelector(".all_contacts")
        const view_btn = document.querySelector(".view")
        const delete_btn = document.querySelector(".delete")
        const edit_btn = document.querySelector(".edit")


        recent_contacts = function(em){
            const el = `
                <tr>
                    <td>${em.name}</td>
                    <td>${em.email}</td>
                    <td>${em.service}</td>
                    <td>${em.created_at}</td>
                </tr>
            `
            return el;
        }

        const get_recent_contacts = function(){
            fetch("http://localhost/digital_ke/admin/v1/allcontact.php",{
                "method":"POST",
                "headers":{
                    "content-Type": "application/JSON ; charset=utf-8"
                },
                // "body":JSON.stringify(user)
            }).then(res => {
                return res.json();
             }).then(data => {
                // console.log(data)
                if(data.status == "success"){
                    data.data.forEach(element => {
                        // console.log(element)
                        contacts.innerHTML += recent_contacts(element)
                    });
                }else{
                    contacts.innerHTML = `<tr><td colspan="4">No recent contacts.</td></tr>`
                }
            })
        }

        get_recent_contacts();


        
        all_contacts = function(elem){
            const el = `
                <tr>
                    <td><input type="checkbox" name="selected[]" value="${elem.id}" data-email="${elem.id}"></td>
                    <td>${elem.id}</td>
                    <td>${elem.name}</td>
                    <td>${elem.email}</td>
                    <td>${elem.phone}</td>
                    <td>${elem.service}</td>
                    <td>${elem.message}</td>
                    <td>${elem.created_at}</td>
                    <td>
                        <a data-id="${elem.id}" class="btn btn-sm btn-info view"><i data-id="${elem.id}" class="fas fa-eye"></i></a>
                        <!--<a data-id="${elem.id}" class="btn btn-sm btn-warning edit"><i data-id="${elem.id}" class="fas fa-edit"></i></a>-->
                        <a data-id="${elem.id}" class="btn btn-sm btn-danger del"><i data-id="${elem.id}" class="fas fa-trash"></i></a>
                        <a data-id="${elem.email}" class="btn btn-sm btn-primary reply"><i data-id="${elem.email}" class="fas fa-reply">send mail</i></a>
                    </td>
                </tr>
                                    
            `
            return el;
        }

        const get_allcontacts = function(){
            fetch("http://localhost/digital_ke/admin/v1/allcontact.php",{
                "method":"POST",
                "headers":{
                    "content-Type": "application/JSON ; charset=utf-8"
                },
                // "body":JSON.stringify(user)
            }).then(res => {
                return res.json();
             }).then(data => {
                // console.log(data)
                if(data.status == "success"){

                    data.data.forEach(element => {
                        // console.log(element)
                        available_contacts.innerHTML += all_contacts(element)
                    });
                }else{
                    contacts.innerHTML = `<tr><td colspan="9">No contacts found.</td></tr>`
                }
            })
        }

get_allcontacts();



        const delete_contact = function(contact){
            fetch("http://localhost/digital_ke/admin/v1/delete.php",{
                "method":"POST",
                "headers":{
                    "content-Type": "application/JSON ; charset=utf-8"
                },
                "body":JSON.stringify(contact)
            }).then(res => {
                return res.json();
             }).then(data => {
                // console.log(data)
                if(data.status == "success"){
                    alert("Deleted successfully")
                }else{
                    alert("Error! contact not deleted");
                }
            })
        }
available_contacts.addEventListener("click", (ev)=>{
    ev.preventDefault()
    // console.log(ev.target.dataset.id)
    if(ev.target.classList.contains("view") || ev.target.classList.contains("fa-eye")){
        window.location.href = `http://localhost/digital_ke/admin/view.html?id=${ev.target.dataset.id}`
        console.log(`View : ${ev.target.dataset.id}`);
    }else if(ev.target.classList.contains("reply") || ev.target.classList.contains("fa-reply")){
        window.location.href = `http://localhost/digital_ke/admin/send_mail.html?email=${ev.target.dataset.id}`
        console.log(`Edit : ${ev.target.dataset.id}`);
    }else if(ev.target.classList.contains("del") || ev.target.classList.contains("fa-trash")){
        const id = {
            "id": ev.target.dataset.id
        }
        // delete_contact(id)
        console.log(`Trash : ${ev.target.dataset.id}`);
    }else{
        return
    }
})
