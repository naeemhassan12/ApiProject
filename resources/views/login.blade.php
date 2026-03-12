<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="col-md-4 mx-auto card p-4">
        <h4 class="text-center mb-4">Login</h4>

        <div id="errorAlert" class="alert alert-danger alert-dismissible fade hide" role="alert">
            <span id="errorMessage"></span>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

        <div class="alert alert-info mb-3">
            <strong>Test Credentials:</strong><br>
            Email: <span id="credEmail">test@example.com</span><br>
            Password: <span id="credPassword">password</span>
        </div>

        <form id="loginForm" onsubmit="return false;">
            <input type="text" id="email" class="form-control mb-2" placeholder="Email" required>
            <input type="text" id="password" class="form-control mb-3" placeholder="Password" required>
            <button type="button" onclick="login()" id="loginBtn" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function login(){
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const loginBtn = document.getElementById('loginBtn');
    const errorAlert = document.getElementById('errorAlert');

    // Validate inputs
    if (!email || !password) {
        showError('Please fill in all fields');
        return;
    }

    // Disable button and show loading state
    loginBtn.disabled = true;
    loginBtn.innerHTML = 'Logging in...';
    errorAlert.classList.add('hide');

    axios.post('/api/login', {
        email: email,
        password: password
    }).then(res => {
        if (res.data.token) {
            localStorage.setItem('token', res.data.token);
            window.location = '/dashboard';
        } else {
            showError('No token received');
            loginBtn.disabled = false;
            loginBtn.innerHTML = 'Login';
        }
    }).catch(error => {
        let errorMsg = 'Login failed. Please check your credentials.';

        if (error.response?.status === 401) {
            errorMsg = 'Invalid email or password';
        } else if (error.response?.data?.error) {
            errorMsg = error.response.data.error;
        } else if (error.message) {
            errorMsg = error.message;
        }

        showError(errorMsg);
        loginBtn.disabled = false;
        loginBtn.innerHTML = 'Login';
    });
}

function showError(message){
    const errorAlert = document.getElementById('errorAlert');
    const errorMessage = document.getElementById('errorMessage');
    errorMessage.textContent = message;
    errorAlert.classList.remove('hide');
    errorAlert.classList.add('show');
}

// Allow Enter key to submit form
document.getElementById('loginForm').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        login();
    }
});
</script>

</body>
</html>
