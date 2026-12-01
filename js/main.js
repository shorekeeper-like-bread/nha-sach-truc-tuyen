/* main.js - xử lý phía trình duyệt: nút +/- số lượng, xác nhận xóa, kiểm tra mật khẩu nhập lại */
(function () {
  // Nút -/+ của ô số lượng (chi tiết sản phẩm + giỏ hàng)
  document.querySelectorAll(".qty").forEach(function (box) {
    var input = box.querySelector("input[type=number]");
    if (!input) return;
    box.querySelectorAll("button[data-step]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var min = parseInt(input.min || "1", 10), max = parseInt(input.max || "99", 10);
        var v = (parseInt(input.value, 10) || min) + parseInt(btn.dataset.step, 10);
        v = Math.max(min, Math.min(max, v));
        if (String(v) !== input.value) {
          input.value = v;
          if (input.dataset.auto && input.form) input.form.submit();   // giỏ hàng: tự gửi form cập nhật
        }
      });
    });
    if (input.dataset.auto) {
      input.addEventListener("change", function () { if (input.form) input.form.submit(); });
    }
  });

  // Xác nhận trước khi xóa
  document.querySelectorAll("form[data-confirm]").forEach(function (f) {
    f.addEventListener("submit", function (e) {
      if (!window.confirm(f.dataset.confirm)) e.preventDefault();
    });
  });

  // Đăng ký: mật khẩu nhập lại phải khớp
  var mk = document.getElementById("matkhau"), nl = document.getElementById("nhaplai");
  if (mk && nl) {
    var kiemTra = function () { nl.setCustomValidity(mk.value === nl.value ? "" : "Mật khẩu nhập lại không khớp"); };
    mk.addEventListener("input", kiemTra);
    nl.addEventListener("input", kiemTra);
  }
})();
