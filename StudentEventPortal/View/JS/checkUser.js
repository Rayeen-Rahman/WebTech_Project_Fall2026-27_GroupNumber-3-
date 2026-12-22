function checkUser()
{
    let StudentID = document.getElementById("StudentID").value;

    let response = document.getElementById("userresponse");

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if (this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            response.innerHTML = "Error checking Student ID";
        }
    }

    xhttp.open(
        "POST",
        "../../Controller/StudentRegistrationController.php",
        true
    );

    xhttp.setRequestHeader(
        "Content-Type",
        "application/x-www-form-urlencoded"
    );

    xhttp.send(
        "checkUser=1&StudentID=" + encodeURIComponent(StudentID)
    );
}
