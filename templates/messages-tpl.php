<?php

declare(strict_types=1);

require_once(__DIR__ . '/../classes/user-class.php');
require_once(__DIR__ . '/../classes/messages-class.php');
require_once(__DIR__ . '/../classes/service-class.php');
require_once(__DIR__ . '/../functions/image-handler.php');
require_once(__DIR__ . '/../functions/encode.php');
?>

<?php function drawMessages(PDO $db, int $userId, ?int $contactId): void
{   
    $contacts = Message::getRecentContacts($db, $userId);
    $messages = $contactId !== null ? Message::getConversation($db, $userId, $contactId, 100) : [];
    $contact = User::getUserById($db, $contactId);
    $profilePic = getImagePath($contact->profilePic);
    $isFreelancer = User::isFreelancer($db, $contactId);
?>
    <main class="messages-main">
        <div class="messages-container">
            <aside class="contact-list">
                <a href="messages.php"><h2>Messages</h2></a>
                <?php foreach ($contacts as $c): 
                    $user = User::getUserById($db, $c['id']);
                    $image = getImagePath($user->profilePic);
                ?>
                    <a href="?contact_id=<?= encode((string)$c['id']) ?>" class="contact-item <?= $contactId === (int)$c['id'] ? 'active' : '' ?>">
                        <img src="<?= $image ?>" class="profile-pic">
                        <p><?= encode($c['username']) ?></p>
                    </a>
                <?php endforeach; ?>
            </aside>
            <section class="message-view">
                <?php if ($contactId !== 0): ?>
                    <section class='message-bar'>
                        <a href="../pages/<?= $isFreelancer ? 'freelancerprofile.php?id=' : 'clientprofile.php?id=' ?><?=encode(strval($contactId))?>" class="contact-item">
                            <img src="<?= $profilePic ?>" class="profile-pic">
                            <p><?= encode($contact->name) ?></p>
                        </a>
                    </section>
                    <div class="conversation">
                        <?php foreach ($messages as $message): ?>
                            <div class="message-bubble <?= $message->sender_id === $userId ? 'sent' : 'received' ?>">
                                <?php if (!empty($message->content)): ?>
                                    <p><?= encode($message->content) ?></p>
                                <?php endif; ?>

                                <?php if (!empty($message->file_path)): ?>
                                    <?php
                                    $fileExists = file_exists($message->file_path);
                                    $fileName = $fileExists ? encode(basename($message->file_name)) : null;
                                    ?>
                                    <p class="message-file">
                                        <?php if ($fileExists): ?>
                                            <a href="<?= encode($message->file_path) ?>" download="<?= encode($fileName) ?>">
                                                📎 <?= encode($fileName) ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="file-error" title="File missing">
                                                ⚠️ This file is no longer available
                                            </span>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ($message->service_id ): ?>
                                    <p class="service-link">
                                        <a href="../pages/service.php?id=<?= encode((string)$message->service_id) ?>">
                                            <strong>Related to an order on this service.</strong>
                                        </a>
                                    </p>
                                <?php endif; ?>
                                <small><?= encode($message->date) ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <form class="send-message-form" id="sendMessageForm">
                        <input type="hidden" name="receiver_id" value="<?= encode((string)$contactId) ?>">
                        <textarea name="message" placeholder="Type your message..."></textarea>
                        <label for="messageFileInput" class="file-upload-icon" title="Attach file">📎</label>
                        <input id="messageFileInput"
                            type="file"
                            name="file"
                            accept=".pdf,.txt,.doc,.docx,application/pdf,text/plain,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                        <button type="submit">Send</button>
                    </form>
                <?php else: ?>
                    <div class="no-contact-selected">
                        <h3> Your Messages </h3>
                        <p>Please select a contact to start chatting.</p>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>
    <script>
        const USER_ID = <?= json_encode($userId) ?>;
    </script>
<?php } ?>