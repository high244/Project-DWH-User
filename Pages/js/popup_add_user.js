// Fungsi untuk membuka modal
document.getElementById("add-resident-btn").addEventListener("click", function () {
    document.getElementById("modal").style.display = "block";
});

// Fungsi untuk menutup modal
document.getElementById("close-btn").addEventListener("click", function () {
    document.getElementById("modal").style.display = "none";
});

// Fungsi untuk menyimpan data
document.getElementById("save-btn").addEventListener("click", function () {
    // Ambil data dari input form
    const fullName = document.getElementById("full-name").value.trim();
    const gender = document.getElementById("gender").value;
    const phoneNumber = document.getElementById("phone-number").value.trim();
    const address = document.getElementById("address").value.trim();
    const status = document.getElementById("status").value;

    // Validasi data
    if (!fullName || !gender || !phoneNumber || !address || !status) {
        alert("Please fill in all fields");
        return;
    }

    // Kirim data ke server menggunakan fetch
    fetch("save_resident.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            full_name: fullName,
            gender: gender,
            phone_number: phoneNumber,
            address: address,
            status: status,
        }),
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error("Network response was not ok " + response.statusText);
            }
            return response.json();
        })
        .then((data) => {
            if (data.success) {
                alert("Data saved successfully!");
                document.getElementById("modal").style.display = "none";
                // Refresh data di halaman tanpa reload
                // (Tambahkan logika untuk memperbarui tabel data jika diperlukan)
                location.reload(); // Hanya gunakan ini jika diperlukan
            } else {
                alert("Failed to save data: " + data.error);
            }
        })
        .catch((error) => {
            console.error("Error:", error);
            alert("An error occurred while saving data. Please try again.");
        });
});
