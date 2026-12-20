// Hỏi lại trước khi xoá: thêm class "btn-xoa" vào nút/đường dẫn xoá
document.querySelectorAll('.btn-xoa').forEach(function (nut) {
    nut.addEventListener('click', function (e) {
        if (!confirm('Bạn có chắc chắn muốn xoá không?')) {
            e.preventDefault();
        }
    });
});

// Trang nhập điểm: tự tính điểm tổng kết khi gõ điểm
function tinhDiemChu(d) {
    if (d >= 8.5) return 'A';
    if (d >= 8.0) return 'B+';
    if (d >= 7.0) return 'B';
    if (d >= 6.5) return 'C+';
    if (d >= 5.5) return 'C';
    if (d >= 5.0) return 'D+';
    if (d >= 4.0) return 'D';
    return 'F';
}

document.querySelectorAll('tr.dong-diem').forEach(function (dong) {
    var cacO = dong.querySelectorAll('input.o-diem');

    function capNhat() {
        var cc = cacO[0].value.replace(',', '.');
        var gk = cacO[1].value.replace(',', '.');
        var ck = cacO[2].value.replace(',', '.');
        var oTongKet = dong.querySelector('.tong-ket');
        var oDiemChu = dong.querySelector('.diem-chu');

        if (cc === '' || gk === '' || ck === '') {
            oTongKet.textContent = '-';
            oDiemChu.textContent = '-';
            return;
        }
        var tk = Math.round((cc * 0.1 + gk * 0.3 + ck * 0.6) * 10) / 10;
        oTongKet.textContent = tk.toFixed(1);
        oDiemChu.textContent = tinhDiemChu(tk);
    }

    cacO.forEach(function (o) {
        o.addEventListener('input', function () {
            // Tô đỏ nếu điểm không hợp lệ
            var v = o.value.replace(',', '.');
            if (v !== '' && (isNaN(v) || v < 0 || v > 10)) {
                o.classList.add('is-invalid');
            } else {
                o.classList.remove('is-invalid');
            }
            capNhat();
        });
    });
});
