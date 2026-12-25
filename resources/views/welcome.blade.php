<h1>Workshop #HTML-FORM</h1>
<link rel="stylesheet" href="../../public/asset/mystyle.css">
<style>
    body {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin: 0;
    }
</style>
<div class="md:col-7 lg:col-8">
    <h4 class="mb-3">Billing address</h4>
    <form data-bs-validate="" novalidate="">
        <div class="row g-3">
            <div class="sm:col-6"><label for="firstName" class="form-label">First name</label><input type="text"
                    class="form-control" id="firstName" placeholder="" value="" required="">
                <div class="invalid-feedback">Valid first name is required.</div>
            </div>
            <div class="sm:col-6"><label for="lastName" class="form-label">Last name</label><input type="text"
                    class="form-control" id="lastName" placeholder="" value="" required="">
                <div class="invalid-feedback">Valid last name is required.</div>
            </div>
            <div class="col-12"><label for="username" class="form-label">Username</label>
                <div class="input-group"><span class="input-group-text">@</span><input type="text"
                        class="form-control" id="username" placeholder="Username" required="">
                    <div class="invalid-feedback">Your username is required.</div>
                </div>
            </div>
            <div class="col-12"><label for="email" class="form-label">Email <span
                        class="fg-2">(Optional)</span></label><input type="email" class="form-control"
                    id="email" placeholder="you@example.com">
                <div class="invalid-feedback">Please enter a valid email address for shipping updates.</div>
            </div>
            <div class="col-12"><label for="address" class="form-label">Address</label><input type="text"
                    class="form-control" id="address" placeholder="1234 Main St" required="">
                <div class="invalid-feedback">Please enter your shipping address.</div>
            </div>
            <div class="col-12"><label for="address2" class="form-label">Address 2 <span
                        class="fg-2">(Optional)</span></label><input type="text" class="form-control"
                    id="address2" placeholder="Apartment or suite"></div>
            <div class="md:col-5"><label for="country" class="form-label">Country</label><select class="form-control"
                    id="country" required="">
                    <option value="">Choose...</option>
                    <option>United States</option>
                </select>
                <div class="invalid-feedback">Please select a valid country.</div>
            </div>
            <div class="md:col-4"><label for="state" class="form-label">State</label><select class="form-control"
                    id="state" required="">
                    <option value="">Choose...</option>
                    <option>California</option>
                </select>
                <div class="invalid-feedback">Please provide a valid state.</div>
            </div>
            <div class="md:col-3"><label for="zip" class="form-label">Zip</label><input type="text"
                    class="form-control" id="zip" placeholder="" required="">
                <div class="invalid-feedback">Zip code required.</div>
            </div>
        </div>
        <hr class="my-4">
        <div class="form-field"><input type="checkbox" id="same-address" class="check"><label
                for="same-address">Shipping address is the same as my billing address</label></div>
        <div class="form-field"><input type="checkbox" id="save-info" class="check"><label for="save-info">Save this
                information for next time</label></div>
        <hr class="my-4">
        <h4 class="mb-3">Payment</h4>
        <div class="my-3">
            <div class="form-field"><input id="credit" name="paymentMethod" type="radio" class="radio"
                    checked="" required=""><label for="credit">Credit card</label></div>
            <div class="form-field"><input id="debit" name="paymentMethod" type="radio" class="radio"
                    required=""><label for="debit">Debit card</label></div>
            <div class="form-field"><input id="paypal" name="paymentMethod" type="radio" class="radio"
                    required=""><label for="paypal">PayPal</label></div>
        </div>
        <div class="row gy-3">
            <div class="md:col-6"><label for="cc-name" class="form-label">Name on card</label><input type="text"
                    class="form-control" id="cc-name" placeholder="" required=""><small class="fg-2">Full
                    name as displayed on card</small>
                <div class="invalid-feedback">Name on card is required</div>
            </div>
            <div class="md:col-6"><label for="cc-number" class="form-label">Credit card number</label><input
                    type="text" class="form-control" id="cc-number" placeholder="" required="">
                <div class="invalid-feedback">Credit card number is required</div>
            </div>
            <div class="md:col-3"><label for="cc-expiration" class="form-label">Expiration</label><input
                    type="text" class="form-control" id="cc-expiration" placeholder="" required="">
                <div class="invalid-feedback">Expiration date required</div>
            </div>
            <div class="md:col-3"><label for="cc-cvv" class="form-label">CVV</label><input type="text"
                    class="form-control" id="cc-cvv" placeholder="" required="">
                <div class="invalid-feedback">Security code required</div>
            </div>
        </div>
        <hr class="my-4"><button class="w-100 btn-solid theme-primary btn-lg" type="submit">Continue to
            checkout</button>
    </form>
</div>
