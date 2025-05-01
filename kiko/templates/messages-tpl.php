<?php 
declare(strict_types = 1); 

require_once(__DIR__ . '/../classes/messages-class.php');
?>

<?php function drawMessages(PDO $db, int $userId, ?int $contactId): void { 
    $contacts = Message::getRecentContacts($db, $userId);
    $messages = $contactId !== null ? Message::getConversation($db, $userId, $contactId, 100) : [];
?>
<main>
    <div class="messages-container">
        <aside class="contact-list">
            <h3>Messages</h3>
            <?php foreach ($contacts as $contact): ?>
                <a href="?contact_id=<?= htmlspecialchars((string)$contact['id']) ?>" class="contact-item <?= $contactId === (int)$contact['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($contact['username']) ?>
                </a>
            <?php endforeach; ?>
        </aside>

        <section class="message-view">
        <?php if ($contactId !== 0): ?>
            <div class="conversation">
                <?php foreach ($messages as $message): ?>
                    <div class="message <?= $message->sender_id === $userId ? 'sent' : 'received' ?>">
                        <p><?= htmlspecialchars($message->content) ?></p>
                        <small><?= htmlspecialchars($message->date) ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        <form class="send-message-form" id="sendMessageForm">
            <input type="hidden" name="receiver_id" value="<?= htmlspecialchars((string)$contactId) ?>">
            <textarea name="message" placeholder="Type your message..." required></textarea>
            <button type="submit">Send</button>
        </form>
        <?php else: ?>
            <div class="no-contact-selected">
                <h2> Your Messages </h2>
                <p>Please select a contact to start chatting.</p>
            </div>
        <?php endif; ?>
        </section>
    </div>
</main>
<script> const USER_ID = <?= json_encode($userId) ?>; </script>
<script src="../javascript/messages-handler.js"defer></script>
<script src="../javascript/dynamic-textbar.js"defer></script>
<?php } ?>
