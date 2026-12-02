<?php
$site_name = get_setting('site_name', 'Political Card Maker');
$whatsapp_number = get_setting('whatsapp_number', '+919876543210');
$contact_email = get_setting('contact_email', 'support@politicalcards.local');
?>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <!-- Brand Info -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-orange-600 via-indigo-600 to-green-600 flex items-center justify-center text-white shadow">
                            <i class="fa-solid fa-pen-nib"></i>
                        </div>
                        <span class="text-xl font-black text-white"><?php echo htmlspecialchars($site_name); ?></span>
                    </div>
                    <p class="text-sm text-slate-400">
                        <?php echo __('hero_subtitle'); ?>
                    </p>
                    <div class="pt-2 text-xs text-slate-500 bg-slate-800 p-3 rounded-xl border border-slate-700">
                        <strong>Disclaimer:</strong> <?php echo __('disclaimer'); ?>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-bold text-base mb-4 border-b border-slate-800 pb-2">Quick Links</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="index.php" class="hover:text-white transition"><i class="fa-solid fa-angle-right mr-2 text-indigo-500"></i><?php echo __('home'); ?></a></li>
                        <li><a href="cards.php?category=bjp" class="hover:text-white transition"><i class="fa-solid fa-angle-right mr-2 text-orange-500"></i><?php echo __('bjp'); ?> Cards</a></li>
                        <li><a href="cards.php?category=congress" class="hover:text-white transition"><i class="fa-solid fa-angle-right mr-2 text-sky-500"></i><?php echo __('congress'); ?> Cards</a></li>
                        <li><a href="cards.php?category=other" class="hover:text-white transition"><i class="fa-solid fa-angle-right mr-2 text-purple-500"></i><?php echo __('other'); ?> Cards</a></li>
                        <li><a href="track-order.php" class="hover:text-white transition"><i class="fa-solid fa-angle-right mr-2 text-green-500"></i><?php echo __('track_order'); ?></a></li>
                    </ul>
                </div>

                <!-- Legal & Policy -->
                <div>
                    <h3 class="text-white font-bold text-base mb-4 border-b border-slate-800 pb-2">Legal & Policies</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="privacy-policy.php" class="hover:text-white transition"><i class="fa-solid fa-shield-halved mr-2 text-indigo-500"></i><?php echo __('privacy_policy'); ?></a></li>
                        <li><a href="terms.php" class="hover:text-white transition"><i class="fa-solid fa-file-contract mr-2 text-indigo-500"></i><?php echo __('terms'); ?></a></li>
                        <li><a href="contact.php" class="hover:text-white transition"><i class="fa-solid fa-headset mr-2 text-indigo-500"></i>Contact Support</a></li>
                    </ul>
                </div>

                <!-- Contact & WhatsApp -->
                <div>
                    <h3 class="text-white font-bold text-base mb-4 border-b border-slate-800 pb-2">Connect & Support</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-green-600/20 text-green-400 flex items-center justify-center">
                                <i class="fa-brands fa-whatsapp"></i>
                            </div>
                            <span><?php echo htmlspecialchars($whatsapp_number); ?></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-indigo-600/20 text-indigo-400 flex items-center justify-center">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <span><?php echo htmlspecialchars($contact_email); ?></span>
                        </div>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $whatsapp_number); ?>" target="_blank" class="mt-4 inline-flex items-center justify-center gap-2 w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-4 rounded-xl shadow transition">
                            <i class="fa-brands fa-whatsapp text-lg"></i> Chat on WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_name); ?>. All rights reserved.</p>
                <p>Independent Third-Party Custom Card Creation Platform.</p>
            </div>
        </div>
    </footer>

</body>
</html>
