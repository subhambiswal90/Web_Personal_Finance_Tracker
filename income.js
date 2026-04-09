document.getElementById("incomeForm").addEventListener("submit", function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("income.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
        document.getElementById("incomeForm").reset();
    })
    .catch(err => {
        alert("Error adding income");
        console.error(err);
    });
});
