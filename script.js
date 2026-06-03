document.getElementById('form').addEventListener('submit', function(event) {
    const nama = document.getElementById('nama').value.trim();
    const noHP = document.getElementById('noHP').value.trim();
    const jarak = document.getElementById('jarakTempuh').value;

    if (!isNaN(nama) && nama !== "") {
        alert("Nama harus berupa teks alfabet yang valid!");
        event.preventDefault();
        return;
    }

    if (noHP.length < 9) {
        alert("Nomor HP tidak valid! Minimal harus terdiri dari 10 digit.");
        event.preventDefault(); 
        return;
    }

    if (parseFloat(jarak) <= 0) {
        alert("Jarak tempuh harus lebih besar dari 0 km!");
        event.preventDefault(); 
        return;
    }
    
    const btnSubmit = document.getElementById('submit');
    btnSubmit.value = "Memproses Pesanan...";
    btnSubmit.style.opacity = "0.7";
    btnSubmit.style.pointerEvents = "none";
});