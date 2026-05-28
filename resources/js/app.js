import './bootstrap';

document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', (e) => {
        const deleteBtn = e.target.querySelector('button[type="submit"].btn-danger');
        if (deleteBtn && deleteBtn.textContent.includes('Hapus')) {
            return confirm('Yakin ingin menghapus buku ini?');
        }
    });
});

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

document.querySelectorAll('.form-control').forEach(input => {
    input.addEventListener('change', () => {
        if (input.value.trim() !== '') {
            input.style.borderColor = '#27ae60';
        }
    });
});

document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity 0.3s ease';
        alert.style.opacity = '0';
        setTimeout(() => {
            alert.remove();
        }, 300);
    }, 5000);
});
