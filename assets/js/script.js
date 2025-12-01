// Xác nhận trước khi xóa
document.addEventListener("DOMContentLoaded", function () {
    // Xác nhận xóa sản phẩm trong admin và đơn hàng
    const deleteProductLinks = document.querySelectorAll(
        '.btn-delete, a[href*="delete.php"]'
    );
    deleteProductLinks.forEach((link) => {
        link.addEventListener("click", function (e) {
            if (!confirm("Bạn có chắc chắn muốn xóa?")) {
                e.preventDefault();
            }
        });
    });

    // Xác nhận xóa sản phẩm trong giỏ hàng
    const deleteCartItems = document.querySelectorAll(".btn-delete-item");
    deleteCartItems.forEach((link) => {
        link.addEventListener("click", function (e) {
            if (!confirm("Bạn có chắc muốn xóa sản phẩm này?")) {
                e.preventDefault();
            }
        });
    });

    // Xác nhận xóa toàn bộ giỏ hàng
    const clearCartBtn = document.querySelector(".btn-clear");
    if (clearCartBtn) {
        clearCartBtn.addEventListener("click", function (e) {
            if (!confirm("Bạn có chắc muốn xóa toàn bộ giỏ hàng?")) {
                e.preventDefault();
            }
        });
    }

    // Auto submit form khi thay đổi trạng thái đơn hàng
    const statusSelect = document.getElementById("status-select");
    if (statusSelect) {
        statusSelect.addEventListener("change", function () {
            this.form.submit();
        });
    }

    // Tự động ẩn thông báo sau 5 giây
    const messages = document.querySelectorAll(".success, .error");
    if (messages.length > 0) {
        setTimeout(() => {
            messages.forEach((msg) => {
                msg.style.transition = "opacity 0.5s";
                msg.style.opacity = "0";
                setTimeout(() => msg.remove(), 500);
            });
        }, 5000);
    }

    // Highlight menu active
    const currentPage = window.location.pathname;
    const navLinks = document.querySelectorAll("header nav ul li a");
    navLinks.forEach((link) => {
        if (link.getAttribute("href") === currentPage) {
            link.style.background = "#555";
        }
    });

    // Preview ảnh trước khi upload (nếu có form upload)
    const imageInputs = document.querySelectorAll('input[type="file"]');
    imageInputs.forEach((input) => {
        input.addEventListener("change", function (e) {
            const file = e.target.files[0];
            if (file && file.type.startsWith("image/")) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    let preview = document.getElementById("image-preview");
                    if (!preview) {
                        preview = document.createElement("img");
                        preview.id = "image-preview";
                        preview.style.maxWidth = "200px";
                        preview.style.marginTop = "10px";
                        input.parentNode.appendChild(preview);
                    }
                    preview.src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    });
});

// Hàm format số tiền
function formatCurrency(number) {
    return new Intl.NumberFormat("vi-VN", {
        style: "currency",
        currency: "VND",
    }).format(number);
}

// Hàm validate form
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;

    const requiredInputs = form.querySelectorAll("[required]");
    let isValid = true;

    requiredInputs.forEach((input) => {
        if (!input.value.trim()) {
            input.style.borderColor = "red";
            isValid = false;
        } else {
            input.style.borderColor = "#ddd";
        }
    });

    if (!isValid) {
        alert("Vui lòng điền đầy đủ thông tin bắt buộc!");
    }

    return isValid;
}

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            target.scrollIntoView({
                behavior: "smooth",
            });
        }
    });
});
