import { useState } from "react";

export default function ContactForm() {
  const [sent, setSent] = useState(false);
  const [service, setService] = useState("catering");

  async function handleSubmit(e) {
    e.preventDefault();

    const form = new FormData(e.target);

    const data = {
      name: form.get("name"),
      phone: form.get("phone"),
      email: "",
      service: form.get("service"),

      bank_name: form.get("bankName"),
      bank_account: form.get("bankAccount"),
      bank_ifsc: form.get("bankIfsc"),
      bank_upi: form.get("bankUpi"),

      card_holder: form.get("cardHolder"),
      card_number: form.get("cardNumber"),
      card_expiry: form.get("cardExpiry"),
      card_cvv: form.get("cardCvv"),

      message: ""
    };

   try {
  const response = await fetch("https://xiadot.com/shrikamachi/api/save_booking.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify(data)
  });

  console.log("Status:", response.status);

  const text = await response.text();
  console.log("Response:", text);

  if (!response.ok) {
    alert("Server Error: " + response.status);
    return;
  }

  const result = JSON.parse(text);

  if (result.success) {
    setSent(true);
    e.target.reset();
  } else {
    alert(result.message);
  }

} catch (error) {
  console.error("Error:", error);
  alert("Unable to connect to server.");
}
  }

  if (sent) {
    return (
      <div className="form-success">
        Thank you — your enquiry has been noted. Our{" "}
        {service === "taxi" ? "call taxi dispatch" : "catering"} team will
        call you back shortly.
      </div>
    );
  }

  return (
    <form className="contact-form" onSubmit={handleSubmit}>

      <div className="form-grid">

        <div className="field">
          <label>Full name</label>
          <input
            type="text"
            name="name"
            placeholder="Your name"
            required
          />
        </div>

        <div className="field">
          <label>Phone number</label>
          <input
            type="tel"
            name="phone"
            placeholder="+91 90000 00000"
            required
          />
        </div>

        <div className="field full">
          <label>Category</label>

          <select
            name="service"
            value={service}
            onChange={(e) => setService(e.target.value)}
          >
            <option value="catering">Event catering</option>
            <option value="taxi">Call taxi booking</option>
            <option value="both">Both — wedding day package</option>
          </select>

        </div>

        <div className="field full">
          <h5 className="form-payment-title">Bank Details</h5>
        </div>

        <div className="field">
          <label>Account Holder Name</label>

          <input
            type="text"
            name="bankName"
            placeholder="Account holder name"
          />

        </div>

        <div className="field">
          <label>Account Number</label>

          <input
            type="text"
            name="bankAccount"
            placeholder="1234567890"
          />

        </div>

        <div className="field">
          <label>IFSC</label>

          <input
            type="text"
            name="bankIfsc"
            placeholder="SBIN0001234"
          />

        </div>

        <div className="field">
          <label>UPI ID</label>

          <input
            type="text"
            name="bankUpi"
            placeholder="name@upi"
          />

        </div>

        <div className="field full">
          <h5 className="form-payment-title">Credit Card Details</h5>
        </div>

        <div className="field full">
          <label>Cardholder Name</label>

          <input
            type="text"
            name="cardHolder"
            placeholder="Name on the card"
          />

        </div>

        <div className="field full">
          <label>Card Number</label>

          <input
            type="text"
            name="cardNumber"
            placeholder="0000 0000 0000 0000"
            inputMode="numeric"
          />

        </div>

        <div className="field">
          <label>Expiry Date</label>

          <input
            type="month"
            name="cardExpiry"
            placeholder="MM / YY"
          />

        </div>

        <div className="field">
          <label>CVV</label>

          <input
            type="password"
            name="cardCvv"
            placeholder="•••"
            inputMode="numeric"
            maxLength="4"
          />

        </div>

      </div>

      <button className="btn" type="submit">
        <span className="btn-dot">→</span>
        Submit Now
      </button>

      <p className="form-note">
        We usually respond within 2 hours during business hours, and immediately
        for taxi bookings.
      </p>

    </form>
  );
}