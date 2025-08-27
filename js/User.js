  
    // Add purple outline for btn-outline-purple
    const style = document.createElement('style');
    style.textContent = `
      .btn-outline-purple {
        color: #6f42c1;
        border-color: #6f42c1;
      }
      .btn-outline-purple:hover, .btn-outline-purple:focus {
        background-color: #6f42c1;
        color: white;
        border-color: #5a32a3;
        box-shadow: 0 0.5rem 1rem rgb(90 50 163 / 0.6);
      }
    `;
    document.head.appendChild(style);

    // Show modal on clicking Change Password link
    const changePasswordLink = document.getElementById('changePasswordLink');
    const changePasswordModal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
    changePasswordLink.addEventListener('click', (e) => {
      e.preventDefault();
      changePasswordModal.show();
    });
