/*
 Navicat Premium Data Transfer

 Source Server         : aaa
 Source Server Type    : MySQL
 Source Server Version : 50726 (5.7.26)
 Source Host           : localhost:3306
 Source Schema         : aa

 Target Server Type    : MySQL
 Target Server Version : 50726 (5.7.26)
 File Encoding         : 65001

 Date: 20/11/2024 18:45:39
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for adoption_records
-- ----------------------------
DROP TABLE IF EXISTS `adoption_records`;
CREATE TABLE `adoption_records`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Adoption record ID',
  `user_id` int(11) NOT NULL COMMENT 'User ID',
  `pet_id` int(11) NOT NULL COMMENT 'Pet ID',
  `adoption_date` date NOT NULL COMMENT 'Adoption date',
  `status` enum('pending','approved','rejected') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'pending' COMMENT '领养状态',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation time',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last modified time',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `user_id`(`user_id`) USING BTREE,
  INDEX `pet_id`(`pet_id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 10 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of adoption_records
-- ----------------------------
INSERT INTO `adoption_records` VALUES (5, 5, 1, '2024-11-13', 'approved', '2024-11-13 15:08:03', '2024-11-13 15:16:59');
INSERT INTO `adoption_records` VALUES (8, 5, 4, '2024-11-13', 'pending', '2024-11-13 16:58:30', '2024-11-13 16:58:30');
INSERT INTO `adoption_records` VALUES (7, 4, 6, '2024-11-13', 'approved', '2024-11-13 15:08:18', '2024-11-13 15:16:56');
INSERT INTO `adoption_records` VALUES (9, 3, 2, '2024-11-20', 'pending', '2024-11-20 11:26:25', '2024-11-20 11:26:25');

-- ----------------------------
-- Table structure for appointments
-- ----------------------------
DROP TABLE IF EXISTS `appointments`;
CREATE TABLE `appointments`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `user_id` int(11) NULL DEFAULT NULL COMMENT '用户id',
  `name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'Name',
  `phone` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'Contact information',
  `service` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'Appointment service',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Appointment time',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 189 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of appointments
-- ----------------------------

-- ----------------------------
-- Table structure for categories
-- ----------------------------
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 13 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of categories
-- ----------------------------
INSERT INTO `categories` VALUES (1, 'Staple food');
INSERT INTO `categories` VALUES (2, 'Medical');
INSERT INTO `categories` VALUES (3, 'Nursing');
INSERT INTO `categories` VALUES (4, 'clean');
INSERT INTO `categories` VALUES (5, 'Traction');
INSERT INTO `categories` VALUES (6, 'apparel');
INSERT INTO `categories` VALUES (7, 'snack');
INSERT INTO `categories` VALUES (8, 'Toy');

-- ----------------------------
-- Table structure for message
-- ----------------------------
DROP TABLE IF EXISTS `message`;
CREATE TABLE `message`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `user_id` int(11) NULL DEFAULT NULL COMMENT 'Commenter ID',
  `name` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Name',
  `contact` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Contact information',
  `content` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Message content',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'time',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 10 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of message
-- ----------------------------
INSERT INTO `message` VALUES (2, 5, 'Alice', 'alice@example.com', 'My pet hasnt been eating lately, what can I do?', '2024-11-12 12:01:16');
INSERT INTO `message` VALUES (3, 4, 'Charlie', 'charlie@example.com', 'My pet has been very active lately. Does it need more exercise?', '2024-11-12 12:01:12');
INSERT INTO `message` VALUES (5, 5, 'Charlie', 'charlie@example.com', 'My pet has been very active lately. Does it need more exercise?', '2024-11-12 12:01:17');

-- ----------------------------
-- Table structure for message_replies
-- ----------------------------
DROP TABLE IF EXISTS `message_replies`;
CREATE TABLE `message_replies`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `message_id` int(11) NOT NULL COMMENT 'Reply comment ID',
  `user_id` int(11) NULL DEFAULT NULL COMMENT 'Reply ID',
  `reply_content` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'Reply content',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'time',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `message_id`(`message_id`) USING BTREE,
  INDEX `user_id`(`user_id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 16 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of message_replies
-- ----------------------------
INSERT INTO `message_replies` VALUES (5, 3, 3, 'If your pet is very energetic, you can increase its outdoor activity time.', '2024-11-11 10:00:00');
INSERT INTO `message_replies` VALUES (8, 2, 3, 'It is recommended to vaccinate your pet every year and pay attention to daily cleaning.', '2024-11-10 14:20:00');

-- ----------------------------
-- Table structure for pets
-- ----------------------------
DROP TABLE IF EXISTS `pets`;
CREATE TABLE `pets`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Pet ID',
  `name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'Pet Name',
  `species` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'Pet types',
  `breed` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Pet breeds',
  `age` int(3) NOT NULL COMMENT 'Pet age',
  `gender` enum('male','female') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'Pet gender',
  `description` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL COMMENT 'Pet description',
  `image_path` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Pet image path',
  `status` enum('available','adopted') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'available' COMMENT 'Pet status',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation time',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last modified time',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 12 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of pets
-- ----------------------------
INSERT INTO `pets` VALUES (1, 'Curry', 'Cat', 'English Short', 2, 'female', 'This adorable white kitten has a gentle personality and is suitable for family adoption.', 'uploads/pet/1.jpg', 'adopted', '2024-11-10 14:12:10', '2024-11-13 15:08:03');
INSERT INTO `pets` VALUES (2, 'James', 'Dog', 'Golden Retriever', 3, 'male', 'This lively yellow dog loves outdoor activities and is suitable for families with a yard.', 'uploads/pet/2.jpg', 'adopted', '2024-11-10 14:12:10', '2024-11-20 11:26:25');
INSERT INTO `pets` VALUES (3, 'Black', 'Cat', 'Black Cat', 1, 'male', 'A clever little black cat that loves to play, perfect for families with children.', 'uploads/pet/3.jpg', 'available', '2024-11-10 14:12:10', '2024-11-13 15:16:57');
INSERT INTO `pets` VALUES (4, 'Chaoge', 'Dog', 'Teddy', 4, 'female', 'Well-behaved Teddy dogs are easy to train and suitable for first-time dog owners.', 'uploads/pet/4.jpg', 'adopted', '2024-11-10 14:12:10', '2024-11-13 16:58:30');
INSERT INTO `pets` VALUES (5, 'Smart', 'Cat', 'mixed race', 2, 'female', 'This lively tabby cat loves exploring new environments and is well-suited for patient owners.', 'uploads/pet/5.jpg', 'available', '2024-11-10 14:12:10', '2024-11-13 15:17:01');
INSERT INTO `pets` VALUES (6, 'Ball', 'Cat', 'Hikuma', 1, 'male', 'Adorable Bichon Frise with soft fur, perfect for people who enjoy grooming their pets.', 'uploads/pet/6.jpg', 'adopted', '2024-11-10 14:12:10', '2024-11-13 15:08:18');
INSERT INTO `pets` VALUES (7, 'Gray', 'Cat', 'Gray Cat', 3, 'male', 'A quiet little gray cat that enjoys solitude, suitable for families who appreciate peace and quiet.', 'uploads/pet/7.jpg', 'available', '2024-11-10 14:12:10', '2024-11-11 14:19:07');
INSERT INTO `pets` VALUES (8, 'Xiao Hong', 'Dog', 'Labrador', 5, 'female', 'Loyal Labradors love to be with their owners and are suitable for experienced dog owners.', 'uploads/pet/8.jpg', 'available', '2024-11-10 14:12:10', '2024-11-11 14:19:08');
INSERT INTO `pets` VALUES (9, 'Blue', 'Cat', 'Blue Cat', 2, 'female', 'Elegant blue cats have independent personalities and are suitable for people who like unique pets.', 'uploads/pet/9.jpg', 'available', '2024-11-10 14:12:10', '2024-11-11 14:19:10');
INSERT INTO `pets` VALUES (10, 'Green', 'Dog', 'Chihuahua', 1, 'male', 'The Chihuahua is a small breed, suitable for living in apartments and for people who like small dogs.', 'uploads/pet/10.jpg', 'available', '2024-11-10 14:12:10', '2024-11-11 14:34:20');

-- ----------------------------
-- Table structure for topic_comments
-- ----------------------------
DROP TABLE IF EXISTS `topic_comments`;
CREATE TABLE `topic_comments`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `topic_id` int(11) NOT NULL COMMENT 'Topic ID',
  `user_id` int(11) NOT NULL COMMENT 'User ID',
  `comment` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'Comment content',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Comment time',
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `fk_topic_id`(`topic_id`) USING BTREE,
  INDEX `fk_user_id`(`user_id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 13 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of topic_comments
-- ----------------------------
INSERT INTO `topic_comments` VALUES (1, 1, 3, 'This is a very interesting topic, I really like it!', '2024-11-10 13:51:44');
INSERT INTO `topic_comments` VALUES (2, 1, 3, 'My opinion on this topic is as follows:', '2024-11-10 13:51:44');
INSERT INTO `topic_comments` VALUES (3, 2, 3, 'The pictures in this feature are very attractive, and the content is also excellent.', '2024-11-10 13:51:45');
INSERT INTO `topic_comments` VALUES (4, 2, 4, 'I feel this topic hasn', '2024-11-10 13:51:45');
INSERT INTO `topic_comments` VALUES (8, 4, 4, 'After reading this feature, I have gained some new insights.。', '2024-11-10 13:51:50');
INSERT INTO `topic_comments` VALUES (9, 5, 3, 'The content of the feature is good, but there are some areas that can be further optimized.', '2024-11-10 13:51:52');
INSERT INTO `topic_comments` VALUES (10, 5, 4, 'Thank you for providing this feature; we look forward to more similar content.', '2024-11-10 13:51:53');

-- ----------------------------
-- Table structure for topics
-- ----------------------------
DROP TABLE IF EXISTS `topics`;
CREATE TABLE `topics`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `image_path` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'uploads/topics/default.jpg' COMMENT 'Image path',
  `title` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'title',
  `description` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL COMMENT 'describe',
  `content` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'text',
  `views` int(11) NULL DEFAULT 0 COMMENT 'Pageviews',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation Date',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last modified time',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 14 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of topics
-- ----------------------------
INSERT INTO `topics` VALUES (1, 'uploads/topics/1.jpg', 'Pets and children', 'How to get pets and children to get along harmoniously', 'Interacting with pets can not only foster a child sense of responsibility but also enhance their emotional intelligence. Learn how to build a positive relationship between pets and children....', 255, '2024-11-13 17:03:16', '2024-11-20 18:43:37');
INSERT INTO `topics` VALUES (2, 'uploads/topics/2.jpg', 'Pet adoption and foster care', 'How to adopt a pet and precautions', 'Adopting a pet not only provides them with a warm home but also helps improve societal attitudes towards stray animals. Before adopting, it essential to understand the pet needs and responsibilities....', 188, '2024-11-13 17:03:16', '2024-11-20 18:42:24');
INSERT INTO `topics` VALUES (3, 'uploads/topics/3.jpg', 'Pet breed introduction', 'Explore different pet breeds and find the perfect pet companion for you.', 'Every pet breed has a unique personality and needs. Whether its a cat, dog, or other small animal, choosing the right breed is crucial for the pet health and the harmony of the family....', 122, '2024-11-13 17:03:16', '2024-11-13 17:25:28');
INSERT INTO `topics` VALUES (4, 'uploads/topics/4.jpg', 'Pet health care', 'Secrets to understanding how to properly care for your pet and keep it healthy', 'Pet health care includes regular checkups, dietary management, and appropriate exercise. Ensuring your pet health is something every owner should prioritize....', 165, '2024-11-13 17:03:16', '2024-11-13 17:26:10');
INSERT INTO `topics` VALUES (5, 'uploads/topics/5.jpg', 'Pet training techniques', 'The Importance and Methods of Pet Training', 'Pet training can improve their behavior and quality of life. Through proper methods, pets can learn basic commands and behavioral norms....', 201, '2024-11-13 17:03:16', '2024-11-20 11:26:18');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'id',
  `username` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'username',
  `password` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL COMMENT 'password',
  `real_name` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Real name',
  `contact_info` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Contact information',
  `address` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL COMMENT 'address',
  `avatar` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL COMMENT 'Avatar Path',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation time',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Last modified time',
  `isadmin` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT '0' COMMENT '0：user，1：administrator',
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `username`(`username`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 7 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (4, '123456', '$2y$10$.iW6sDAgbgVfPa2GcmjLw.qktBSt.ptFd70TZqTKFnOZSF0WChORi', 'Pite', '13423456785', 'Beijing Beijing Dongcheng District Changan Avenue', 'uploads/avatar/avatar_672f14440c0113.54639576.png', '2024-11-09 14:06:06', '2024-11-13 10:06:40', '0');
INSERT INTO `users` VALUES (3, 'admin', '$2y$10$0Q5f70vh1Wm4cCxJtarRgejsPGQPfPhdR1296gI4d72ViEklHMaL2', 'admin', '13245673569', 'Beijing Miyun County Miyun District', 'uploads/avatar/avatar_672f14440c0113.54639576.png', '2024-09-16 14:08:54', '2024-11-13 15:53:41', '1');
INSERT INTO `users` VALUES (5, '111111', '$2y$10$.iW6sDAgbgVfPa2GcmjLw.qktBSt.ptFd70TZqTKFnOZSF0WChORi', '李四', '13451231231', 'Beijing Beijing Dongcheng District Changan Avenue', 'uploads/avatar/avatar_672f14440c0113.54639576.png', '2024-11-09 14:06:06', '2024-11-13 10:06:40', '0');

SET FOREIGN_KEY_CHECKS = 1;
