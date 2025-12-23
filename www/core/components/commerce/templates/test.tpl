<!--suppress ALL -->





        <h2>Purchase [[*pagetitle]]</h2>
        <form method="post" action="[[~[[++commerce.cart_resource]]]]">
            <input type="hidden" name="add_to_cart" value="1">

            <label for="add-quantity">Quantity:</label>
            <input type="number" name="products[1234][quantity]" value="1">

            <input class="cta-button" type="submit" value="Add to Cart">
        </form>







