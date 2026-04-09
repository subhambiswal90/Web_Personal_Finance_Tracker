function addExpense() {
    const amount = document.getElementById("amount").value;
    const category = document.getElementById("category").value;
    const payment_method = document.getElementById("payment_method").value;
    const date = document.getElementById("date").value;
    const note = document.getElementById("note").value;

    if (!amount || !category || !payment_method || !date) {
        alert("All fields are required");
        return;
    }

    const data = new FormData();
    data.append("amount", amount);
    data.append("category", category);
    data.append("payment_method", payment_method);
    data.append("date", date);
    data.append("note", note);

    fetch("expense.php", {
        method: "POST",
        body: data
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        document.querySelector("form").reset();
    });
}

function cancel() {
    window.location.href = "dashboard.html";
}
