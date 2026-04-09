fetch("dashboard.php")
    .then(res => res.json())
    .then(data => {
        document.querySelector(".summary.income p").textContent = `₹${data.total_income}`;
        document.querySelector(".summary.expense p").textContent = `₹${data.total_expense}`;
        document.querySelector(".summary.balance p").textContent = `₹${data.balance}`;
        document.querySelector(".summary.month p").textContent = `₹${data.month_total}`;

        const transactionItems = document.querySelectorAll(".transaction-section .expense-item");

        data.transactions.forEach((trx, index) => {
            if (index >= transactionItems.length) return;

            const spans = transactionItems[index].querySelectorAll("span");
            spans[0].textContent = new Date(trx.date).toLocaleDateString();
            spans[1].textContent = trx.description;
            spans[2].textContent = `₹${trx.amount}`;
        });


        for (let i = data.transactions.length; i < transactionItems.length; i++) {
            const spans = transactionItems[i].querySelectorAll("span");
            spans[0].textContent = "-";
            spans[1].textContent = "-";
            spans[2].textContent = "-";
        }
    });
