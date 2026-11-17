-- ----------------------------------------------------------------------------
-- Online Blogging Application - fictional demo data
--
-- Import AFTER database/schema.sql (which already contains the two role rows):
--   mysql -u root your_database < database/seed_demo.sql
--
-- Every person, e-mail address, date and text below is made up. Addresses use
-- the reserved example.com domain. No record from the original database is used.
--
-- Demo logins (all three share the documented demo password  Demo@1234 ):
--   admin@example.com    Admin  (approved, active)  -> Admin panel
--   user@example.com     User   (approved, active)  -> User area
--   pending@example.com  new registration waiting for admin approval
--                        (login shows the "request is under process" message;
--                         approve it from Admin > Manage User > Pending Users)
-- Change or remove these accounts before using the application for real.
--
-- Password hashes were generated with the application's own hash_password()
-- (PHP password_hash, PASSWORD_DEFAULT / bcrypt).
-- Demo rows have no images (user_image / featured_image / blog background are
-- NULL); upload images through the application if you want them.
-- ----------------------------------------------------------------------------

SET NAMES utf8mb4;

/* users: role 1 = Admin, role 2 = User, NULL = not yet approved */
INSERT INTO `user` (`user_id`,`role_id`,`first_name`,`last_name`,`email`,`password`,`gender`,`date_of_birth`,`user_image`,`address`,`is_approved`,`is_active`,`is_online`,`updated_at`) VALUES
(1,1,'Demo','Admin','admin@example.com','$2y$10$5UFB/cw.kl4d.hIwOUISAuM2NMHcHh3Zv.iQnobGSp5PNrugjW8x.','Female','1990-01-01',NULL,'Demo City','Approved','Active','Offline',NOW()),
(2,2,'Demo','Reader','user@example.com','$2y$10$hGyBfhP9l98hV.XO8gaFieSjFRSSS3J.nu9lzpJMHtL4u/RRJqNTS','Male','1995-06-15',NULL,'Sample Town','Approved','Active','Offline',NOW()),
(3,NULL,'Pending','Person','pending@example.com','$2y$10$hggpA0RbEvBFvZPyDAKRxe6YoApJCdouFgjST..NTZ1Eqsf6klwju','Female','1998-03-20',NULL,'Example Village','Pending',NULL,'Offline',NULL);

/* a blog owned by the demo admin */
INSERT INTO `blog` (`blog_id`,`user_id`,`blog_title`,`post_per_page`,`blog_background_image`,`blog_status`,`updated_at`) VALUES
(1,1,'Demo Blog',5,NULL,'Active',NOW());

INSERT INTO `category` (`category_id`,`category_title`,`category_description`,`category_status`,`updated_at`) VALUES
(1,'Technology','Posts about software, gadgets and the web.','Active',NOW()),
(2,'General','Everything else.','Active',NOW());

/* post 1 allows comments, post 2 has comments switched off */
INSERT INTO `post` (`post_id`,`blog_id`,`post_title`,`post_summary`,`post_description`,`featured_image`,`post_status`,`is_comment_allowed`,`updated_at`) VALUES
(1,1,'Welcome to the demo blog','A short first post that shows how posts, categories and comments work.','This is a sample post created for the demo database. Log in as the demo user to follow this blog and leave a comment; log in as the demo admin to approve comments, create blogs, posts and categories.',NULL,'Active',1,NOW()),
(2,1,'Comments are turned off here','An example of a post that does not accept comments.','The author of this post has switched comments off, so the comment box is replaced by a notice.',NULL,'Active',0,NOW());

INSERT INTO `post_category` (`post_category_id`,`post_id`,`category_id`,`updated_at`) VALUES
(1,1,1,NOW()),
(2,2,2,NOW());

/* one approved comment and one waiting for moderation */
INSERT INTO `post_comment` (`post_comment_id`,`post_id`,`user_id`,`comment`,`is_active`) VALUES
(1,1,2,'Great first post!','Active'),
(2,1,2,'This comment is waiting for the admin to approve it.','InActive');

INSERT INTO `following_blog` (`follow_id`,`follower_id`,`blog_following_id`,`status`) VALUES
(1,2,1,'Followed');
