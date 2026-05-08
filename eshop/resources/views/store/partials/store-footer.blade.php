<footer class="nm-store-footer">
    <div class="nm-footer-grid">
        <div>
            <h4>About</h4>
            <a href="{{ route('store.home') }}">Contact Us</a>
            <a href="{{ route('store.home') }}">About Us</a>
            <a href="{{ route('store.vendor.apply') }}">Become a Seller</a>
            <a href="{{ route('store.search') }}">Nodemart Stories</a>
        </div>
        <div>
            <h4>Help</h4>
            <a href="{{ route('store.orders') }}">Payments</a>
            <a href="{{ route('store.orders') }}">Shipping</a>
            <a href="{{ route('store.orders') }}">Cancellation & Returns</a>
            <a href="mailto:support@nodemart.in">FAQ</a>
        </div>
        <div>
            <h4>Policy</h4>
            <a href="{{ route('store.search') }}">Return Policy</a>
            <a href="{{ route('store.search') }}">Terms Of Use</a>
            <a href="{{ route('store.search') }}">Security</a>
            <a href="{{ route('store.search') }}">Privacy</a>
        </div>
        <div>
            <h4>Mail Us</h4>
            <p>Nodemart Internet Private Limited,<br>Electronics Trade Hub,<br>Bengaluru, Karnataka, India</p>
            <p>Email: <a href="mailto:support@nodemart.in">support@nodemart.in</a></p>
            <div class="nm-footer-social">
                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="https://x.com" target="_blank" rel="noopener noreferrer" aria-label="X"><i class="fab fa-x-twitter"></i></a>
                <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>
    <div class="nm-footer-bottom">
        <span>&copy; {{ date('Y') }} Nodemart. All rights reserved.</span>
        <span>Customer Care: <a href="tel:+910114567000">+91 011-4567000</a></span>
        <span>Staff login: <a href="{{ route('admin.login') }}">Admin Portal</a></span>
    </div>
</footer>
