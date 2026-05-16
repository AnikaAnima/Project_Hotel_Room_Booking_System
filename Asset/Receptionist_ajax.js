function ReceptionistLogin(event){

    event.preventDefault();

    var email = document.getElementById("email").value;
    var password = document.getElementById("password").value;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "../Controller/ReceptionistController.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function(){
        if(xhr.readyState == 4 && xhr.status == 200){

            console.log(xhr.responseText);

            var res = JSON.parse(xhr.responseText);

            if(res.status === "success"){
                window.location.href = "../View/ReceptionistDashboardView.php";
            }else{
                alert("Login failed. Check your credentials.");
            }
        }
    };

    xhr.send("action=Login&email=" + encodeURIComponent(email) + "&password=" + encodeURIComponent(password));
}