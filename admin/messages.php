<?php
// 包含数据库连接文件
require_once '../conn.php';
session_start(); // 确保 session 可用

// 获取当前登录用户的ID (假设通过 session 获取)
$currentUserId = $_SESSION['user_id']; // 当前用户的 ID 存储在 session 中

// 查询当前用户的 isadmin 权限
$isAdminQuery = "SELECT isadmin FROM users WHERE id = ?";
$stmt = $conn->prepare($isAdminQuery);
$stmt->bind_param('i', $currentUserId);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();
$isAdmin = $userData['isadmin']; // 获取 isadmin 的值
$stmt->close();

// 获取留言列表，包括留言和回复
$commentQuery = "SELECT m.id AS message_id, m.content AS message_content, m.created_at AS message_time,
                    u.username AS message_username, u.avatar AS message_avatar
                 FROM message m
                 LEFT JOIN users u ON m.user_id = u.id
                 ORDER BY m.created_at DESC";
$commentResult = $conn->query($commentQuery);

// 分页设置（如果需要）
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 5;
$offset = ($page - 1) * $itemsPerPage;

// 获取总留言数
$totalCommentsQuery = "SELECT COUNT(*) AS total FROM message";
$totalCommentsResult = $conn->query($totalCommentsQuery);
$totalComments = $totalCommentsResult->fetch_assoc()['total'];

// 计算总页数
$totalPages = ceil($totalComments / $itemsPerPage);

// 获取留言列表，带分页
$commentQuery = "SELECT m.id AS message_id, m.content AS message_content, m.created_at AS message_time,
                    u.username AS message_username, u.avatar AS message_avatar
                 FROM message m
                 LEFT JOIN users u ON m.user_id = u.id
                 ORDER BY m.created_at DESC
                 LIMIT $offset, $itemsPerPage";
$commentResult = $conn->query($commentQuery);
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>留言板</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="" />
    <link rel="stylesheet" href="css/center.css">
    <link rel="stylesheet" href="css/info.css">
    <link rel="stylesheet" href="css/message.css">
</head>

<body>
    <div class="xtx_body">
        <div class="wrapper">
            <!-- 侧边栏 -->
            <?php include 'aside.php'; ?>
            <!-- 侧边栏 -->
            <!-- 主题内容 -->
            <div class="main">
                <div class="container comment-section">
                    <!-- 留言信息展示 -->
                    <?php while ($comment = $commentResult->fetch_assoc()): ?>
                        <div class="comment-item">
                            <div class="user-info">
                                <img src="../<?php echo $comment['message_avatar'] ? $comment['message_avatar'] : 'default-avatar.png'; ?>" alt="avatar">
                                <?php echo htmlspecialchars($comment['message_username']); ?> <small>(<?php echo $comment['message_time']; ?>)</small>

                                <!-- 删除留言按钮 -->
                                <?php if ($isAdmin): ?>
                                    <a href="javascript:void(0);" class="delete-message" data-message-id="<?php echo $comment['message_id']; ?>">删除留言</a>
                                <?php endif; ?>
                            </div>
                            <div class="comment-content">
                                <img src='../images/tw.svg' alt=''><span><?php echo nl2br(htmlspecialchars($comment['message_content'])); ?></span>
                            </div>

                            <!-- 显示留言的回复 -->
                            <?php
                            $repliesQuery = "SELECT r.id AS reply_id, r.reply_content, r.created_at AS reply_time, u.username AS reply_username, u.avatar AS reply_avatar
                                         FROM message_replies r
                                         LEFT JOIN users u ON r.user_id = u.id
                                         WHERE r.message_id = ?
                                         ORDER BY r.created_at ASC";
                            $repliesStmt = $conn->prepare($repliesQuery);
                            $repliesStmt->bind_param('i', $comment['message_id']);
                            $repliesStmt->execute();
                            $repliesResult = $repliesStmt->get_result();
                            ?>

                            <div class="reply-section">
                                <?php if ($repliesResult->num_rows > 0): ?>
                                    <?php while ($reply = $repliesResult->fetch_assoc()): ?>
                                        <div class="reply-item">
                                            <div class="user-info">
                                                <img src="../<?php echo $reply['reply_avatar'] ? $reply['reply_avatar'] : 'default-avatar.png'; ?>" alt="avatar">
                                                <?php echo htmlspecialchars($reply['reply_username']); ?> <small>(<?php echo $reply['reply_time']; ?>)</small>

                                                <!-- 撤回按钮 -->
                                                <?php if ($isAdmin || $reply['reply_username'] == $_SESSION['username']): ?>
                                                    <a href="javascript:void(0);" class="retract-reply" data-reply-id="<?php echo $reply['reply_id']; ?>">撤销回复</a>
                                                <?php endif; ?>
                                            </div>
                                            <div class="comment-content"><?php echo nl2br(htmlspecialchars($reply['reply_content'])); ?></div>
                                        </div>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <button class="reply-button" data-toggle="modal" data-target="#replyModal" data-message-id="<?php echo $comment['message_id']; ?>" data-user-id="<?php echo $currentUserId; ?>">回复</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>

                    <!-- 分页导航 -->
                    <div class="pagination">
                        <?php if ($totalPages > 1): ?>
                            <?php
                            $queryString = $_GET;
                            unset($queryString['page']);
                            $baseUrl = '?' . http_build_query($queryString);
                            ?>

                            <?php if ($page > 1): ?>
                                <a href="<?php echo $baseUrl . '&page=' . ($page - 1); ?>">上一页</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <?php if ($i == $page): ?>
                                    <span class="current"><?php echo $i; ?></span>
                                <?php else: ?>
                                    <a href="<?php echo $baseUrl . '&page=' . $i; ?>"><?php echo $i; ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a href="<?php echo $baseUrl . '&page=' . ($page + 1); ?>">下一页</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- 主题内容 -->
        </div>
    </div>


    <!-- 模态框 -->
    <div class="modal fade" id="replyModal" tabindex="-1" role="dialog" aria-labelledby="replyModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <form action="action/submit_reply.php" method="POST">
                        <input type="hidden" name="message_id" id="message_id">
                        <input type="hidden" name="user_id" id="user_id" value="<?php echo $currentUserId; ?>">
                        <div class="form-group">
                            <label for="reply_content">回复内容</label>
                            <textarea class="form-control" id="reply_content" name="reply_content" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">提交回复</button>
                        <button type="button" class="btn close" data-dismiss="modal" aria-label="Close">取消</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 引入 jQuery 和 Bootstrap JS -->
    <script src="../js/jquery-2.2.3.min.js"></script>
    <script src="../js/bootstrap.js"></script>

    <script>
        // 当点击“回复”按钮时，填充模态框中的留言ID和当前用户ID
        $('#replyModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // 触发事件的按钮
            var messageId = button.data('message-id'); // 获取留言ID
            var userId = button.data('user-id'); // 获取用户ID
            var modal = $(this);
            modal.find('#message_id').val(messageId);
            modal.find('#user_id').val(userId);
        });
    </script>
    <script>
        $(document).ready(function() {
            // 删除留言
            $('.delete-message').click(function() {
                const messageId = $(this).data('message-id');
                if (confirm('确定要删除这条留言及其所有回复吗？')) {
                    $.post('action/delete_message.php', {
                        message_id: messageId
                    }, function(response) {
                        if (response.success) {
                            location.reload(); // 删除成功后刷新页面
                        } else {
                            alert(response.message || '删除失败');
                        }
                    }, 'json');
                }
            });

            // 撤回回复
            $('.retract-reply').click(function() {
                const replyId = $(this).data('reply-id');
                if (confirm('确定要撤回这条回复吗？')) {
                    $.post('action/retract_reply.php', {
                        reply_id: replyId
                    }, function(response) {
                        if (response.success) {
                            location.reload(); // 撤回成功后刷新页面
                        } else {
                            alert(response.message || '撤回失败');
                        }
                    }, 'json');
                }
            });
        });
    </script>
</body>

</html>