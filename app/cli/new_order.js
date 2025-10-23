document.getElementById("orderForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  const orderData = {
    name: document.getElementById("clientName").value,
    address: document.getElementById("clientAddress").value,
    email: document.getElementById("clientEmail").value,
    phone: document.getElementById("clientPhone").value,
    products: []
  };

  // collect checked products
  document.querySelectorAll(".product").forEach(div => {
    const checkbox = div.querySelector("input[type='checkbox']");
    const qty = div.querySelector(".qty");
    const price = div.querySelector(".price");

    if (checkbox.checked) {
      orderData.products.push({
        name: checkbox.value,
        quantity: parseInt(qty.value),
        price: parseFloat(price.textContent)
      });
    }
  });

  console.log("➡️ Sending:", orderData);

  try {
    const res = await fetch("../srv/save_order.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(orderData)
    });

    const result = await res.json();
    console.log("⬅️ Response:", result);

    if (result.success) {
      alert(`✅ Order saved!\nTotal with VAT: €${result.total}`);
    } else {
      alert("⚠️ " + result.error);
    }
  } catch (err) {
    console.error(err);
    alert("❌ Network error or server problem");
  }
});

