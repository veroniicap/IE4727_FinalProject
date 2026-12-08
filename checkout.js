const checkoutBtn = document.getElementById("checkoutBtn");
const checkoutMsg = document.getElementById("checkoutMsg");

if (checkoutBtn) {
    checkoutBtn.addEventListener("click", async () => {
        checkoutBtn.disabled = true;               // stops double-clicks creating two orders
        checkoutMsg.textContent = "Placing your order...";

        try {
            const response = await fetch("checkout.php", { method: "POST" });
            const data = await response.json();

            checkoutMsg.textContent = data.message;

            if (data.ok) {
                // success: go to the account page, where the order history shows the new order
                setTimeout(() => {
                    window.location.href = "account.php";
                }, 1500);
            } else {
                checkoutBtn.disabled = false;      // let them try again
            }
        } catch (error) {
            checkoutMsg.textContent = "Something went wrong. Please try again.";
            checkoutBtn.disabled = false;
        }
    });
}