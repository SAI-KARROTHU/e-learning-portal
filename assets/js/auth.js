// Authentication JavaScript

// Register form handling
document.getElementById('registerForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const fullName = document.getElementById('fullName').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    if (password !== confirmPassword) {
        showToast('error', 'Passwords do not match');
        return;
    }
    
    try {
        const response = await fetch('api/auth.php?action=register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                fullName,
                email,
                password
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('success', 'Registration successful! Please verify your email.');
            showOTPModal(email);
        } else {
            showToast('error', data.message);
        }
    } catch (error) {
        console.error('Registration error:', error);
        showToast('error', 'Registration failed');
    }
});

// Login form handling
document.getElementById('loginForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    
    try {
        const response = await fetch('api/auth.php?action=login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                email,
                password
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('success', 'Login successful!');
            
            // Redirect based on role
            if (data.data.user.role === 'admin') {
                window.location.href = 'admin/dashboard.php';
            } else {
                window.location.href = 'dashboard.php';
            }
        } else {
            if (data.data && data.data.requiresOTP) {
                showOTPModal(email);
            } else {
                showToast('error', data.message);
            }
        }
    } catch (error) {
        console.error('Login error:', error);
        showToast('error', 'Login failed');
    }
});

// Show OTP modal
function showOTPModal(email) {
    document.getElementById('otpEmail').value = email;
    document.getElementById('otpModal').style.display = 'flex';
    
    // Focus first OTP input
    document.querySelector('.otp-input').focus();
}

// OTP input handling
document.querySelectorAll('.otp-input').forEach((input, index, inputs) => {
    input.addEventListener('input', function(e) {
        const value = e.target.value;
        
        // Move to next input if value is entered
        if (value.length === 1 && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }
    });
    
    input.addEventListener('keydown', function(e) {
        // Move to previous input on backspace
        if (e.key === 'Backspace' && !e.target.value && index > 0) {
            inputs[index - 1].focus();
        }
    });
    
    // Handle paste
    input.addEventListener('paste', function(e) {
        e.preventDefault();
        const pasteData = e.clipboardData.getData('text').slice(0, 6);
        
        pasteData.split('').forEach((char, i) => {
            if (inputs[i]) {
                inputs[i].value = char;
            }
        });
        
        // Focus last filled input
        const lastIndex = Math.min(pasteData.length, inputs.length) - 1;
        if (lastIndex >= 0) {
            inputs[lastIndex].focus();
        }
    });
});

// OTP form handling
document.getElementById('otpForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const email = document.getElementById('otpEmail').value;
    const otpInputs = document.querySelectorAll('.otp-input');
    let otp = '';
    
    otpInputs.forEach(input => {
        otp += input.value;
    });
    
    if (otp.length !== 6) {
        showToast('error', 'Please enter complete OTP');
        return;
    }
    
    try {
        const response = await fetch('api/auth.php?action=verify_otp', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                email,
                otp
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('success', 'Email verified successfully!');
            
            // Redirect based on role
            if (data.data.user.role === 'admin') {
                window.location.href = 'admin/dashboard.php';
            } else {
                window.location.href = 'dashboard.php';
            }
        } else {
            showToast('error', data.message);
        }
    } catch (error) {
        console.error('OTP verification error:', error);
        showToast('error', 'Verification failed');
    }
});

// Resend OTP
async function resendOTP() {
    const email = document.getElementById('otpEmail').value;
    
    try {
        const response = await fetch('api/auth.php?action=send_otp', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                email
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showToast('success', 'OTP resent successfully!');
        } else {
            showToast('error', data.message);
        }
    } catch (error) {
        console.error('Resend OTP error:', error);
        showToast('error', 'Failed to resend OTP');
    }
}

// Show toast notification
function showToast(type, message) {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
