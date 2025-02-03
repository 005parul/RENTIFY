const form = document.getElementById('form');
const usern = document.getElementById('user');
const password = document.getElementById('pwd');

form.addEventListener("submit", (e) =>
    {
    e.preventDefault();

    // Validation of username and password
    if (usern.value.trim() === '') {
        alert("Username is required.");
        return;
    }
    if (password.value.trim() === '') {
        alert("Password is required.");
        return;
    }

    //Opening home page 
    if (usern.value === "abc" && password.value === "123") 
        {  
            window.open("homepage.html", "_blank", `width=${screen.width},height=${screen.height}`);
        } 
        else 
        {
        alert("Invalid username or password.");
        }
});
