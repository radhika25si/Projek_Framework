<footer class="footer">
    <div class="container footer--flex">
        <div class="footer-start">
            <p>{{ date('Y') }} © Berkah Kue - Toko Roti & Kue Online Terpercaya</p>
        </div>
        <ul class="footer-end">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/auth') }}">Login</a></li>
            <li><a href="{{ url('/register') }}">Register</a></li>
        </ul>
    </div>
</footer>
