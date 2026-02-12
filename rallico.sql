-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 18, 2025 at 10:35 PM
-- Server version: 10.6.20-MariaDB-cll-lve
-- PHP Version: 8.3.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rallico`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `mobile`, `city`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Mehul Makwana', 'ma.makwana36@gmail.com', '09033949499', 'Rajkot', 'asdasdasda', '2023-02-27 12:05:13', '2023-02-27 12:05:13'),
(2, 'asdasdasd', 'ma.makwana36@gmail.com', '09033949499', 'Rajkot', 'asdasdasdadasd', '2023-02-28 00:51:21', '2023-02-28 00:51:21'),
(3, '* * * Apple iPhone 15 Free: http://www.lhci.com/upload/go.php * * * hs=fb474bd7074bc35fda0cfd711677d13b*', 'okebepu@merepost.com', '841642341547', 'pfs46z', '0tsz2w', '2024-03-25 20:44:23', '2024-03-25 20:44:23'),
(4, '* * * <a href=\"http://www.lhci.com/upload/go.php\">Apple iPhone 15 Free</a> * * * hs=fb474bd7074bc35fda0cfd711677d13b*', 'okebepu@merepost.com', '839687650181', 'sodm4s', '9ryfij', '2024-03-25 20:44:28', '2024-03-25 20:44:28'),
(5, 'MasonEvids', 'kaenquirynicholls@gmail.com', '87259527913', 'City', 'Szia, meg akartam tudni az árát.', '2024-03-27 17:23:34', '2024-03-27 17:23:34'),
(6, 'RobertEvids', 'lucido.leinteract@gmail.com', '81565235112', 'Mtskheta', 'Szia, meg akartam tudni az árát.', '2024-04-12 06:18:05', '2024-04-12 06:18:05'),
(7, 'MasonEvids', 'kaenquirynicholls@gmail.com', '86849355826', 'City', 'Salam, qiymətinizi bilmək istədim.', '2024-04-13 02:51:28', '2024-04-13 02:51:28'),
(8, 'RobertEvids', 'lucido.leinteract@gmail.com', '83442388778', 'Mtskheta', 'Sveiki, aš norėjau sužinoti jūsų kainą.', '2024-04-15 10:05:58', '2024-04-15 10:05:58'),
(9, 'Bobbyblits', 'sfdsdfsdfd@gmail.com', '88884682553', 'Celaya', 'Hello! Company Political Science a completely new scientific political system, which has never been seen before in the history of mankind. The document contains 10 pages of detailed description. You can buy this sex-free document for 950$, payment bitcoin. To obtain and pay for it, go to the proxy-tunneled self-hosted site, click Visit Site, register without using personal data, make payment and download the document. Thank you in advance. \r\n \r\nSelf-hosted website:  https://az1jgrh.localto.net/ \r\nIf pages don\'t load - refresh.', '2024-04-23 12:02:07', '2024-04-23 12:02:07'),
(10, 'Duanehot', 'yasen.krasen.13+76347@mail.ru', '83724267374', 'Juuka', 'Odowidjwoidwo wojdwkslqmwjfbjjdwkd jkwlsqswknfbjwjdmkqendj kedwjdbwhbdqjswkdwjfj eqwkdwknf rallico.com', '2024-04-25 17:33:15', '2024-04-25 17:33:15'),
(11, 'Jeraldhourf', 'sheritakenneally4568@hotmail.com', '88612784397', 'Raanana', 'Become a valued partner with https://accsmarket.net and gain access to a vast array of verified accounts spanning multiple digital platforms. \r\nCollaborate with us to expand your business opportunities and cater to the diverse needs of your clients effectively. \r\nWith our reliable platform and dedicated support, partnering with https://accsmarket.net ensures mutual success and growth in the competitive realm of online sales. \r\n \r\n \r\nGo links : https://accsmarket.net \r\n \r\nThx U', '2024-04-26 06:59:50', '2024-04-26 06:59:50'),
(12, 'MasonEvids', 'kaenquirynicholls@gmail.com', '82222623378', 'City', 'Hola, quería saber tu precio..', '2024-04-27 04:54:17', '2024-04-27 04:54:17'),
(13, 'Test', 'admin@gmail.com', '1234567', 'Testing', 'Testing by Developer', '2024-04-27 13:25:41', '2024-04-27 13:25:41'),
(17, 'Sanjana Ahluwalia', 'test@test.com', '9769964880', 'Mumbai', 'Hi', '2024-04-28 14:50:49', '2024-04-28 14:50:49'),
(18, 'Julian', 'lismtuge1990@gmail.com', 'Joseph4779863187', 'Carter', 'Important information for the administrator of the website rallico.com.\r\n\r\nIf you are not the administrator of the website rallico.com, please forward this letter to the person who manages the website rallico.com.\r\n\r\nHello!\r\n\r\nI noticed that your website rallico.com is not using Google AdSense ads. Perhaps you haven’t considered this tool, but it could be a great way to generate additional income from your site.\r\n\r\nI’ve prepared a course in which I explain how to effectively use AdSense to monetize your content without the need to change it.\r\n\r\nHere’s the link where you can review the material: https://adtestingnotes.online\r\n\r\nIf you’d like to learn more or have any questions, I’d be happy to answer!\r\n\r\nBest regards,  \r\nJoseph', '2025-03-02 19:34:22', '2025-03-02 19:34:22');

-- --------------------------------------------------------

--
-- Table structure for table `experiences`
--

CREATE TABLE `experiences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `experiences`
--

INSERT INTO `experiences` (`id`, `name`, `file`, `created_at`, `updated_at`) VALUES
(1, 'Rallico HD Metal vs Canvas Print', 'storage/files/1677664668.canvas-print.png', '2023-03-01 04:27:48', '2023-03-01 04:27:48'),
(2, 'Rallico HD Metal vs Canvas Print', 'storage/files/1677664672.canvas-print.png', '2023-03-01 04:27:52', '2023-03-01 04:27:52');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `files_data`
--

CREATE TABLE `files_data` (
  `id` bigint(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `myfile` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `files_data`
--

INSERT INTO `files_data` (`id`, `name`, `email`, `mobile`, `city`, `message`, `myfile`, `created_at`, `updated_at`) VALUES
(1, 'Test', 'admin@gmail.com', '1234567890', 'rajkot', 'undefined', '1714209709.jpg', '2024-04-27 16:21:49', '2024-04-27 16:21:49'),
(2, 'Test', 'admin@gmail.com', '1234567890', 'rajkot', 'Testing by developer', '1714209973.jpg', '2024-04-27 16:26:13', '2024-04-27 16:26:13'),
(3, 'Test', 'admin@gmail.com', '1234567890', 'rajkot', 'cv cvxcvxc', '1714210073.jpg', '2024-04-27 16:27:53', '2024-04-27 16:27:53'),
(4, 'TEst', 'test@gmail.com', '1234567890', 'Test', 'Testing Lorem Ipsum', '1714218884.jpg', '2024-04-27 18:54:44', '2024-04-27 18:54:44'),
(5, 'Sanjana Ahluwalia', 'tarun8613@gmail.com', '9769964880', 'Mumbai', 'Hi', '1714290707.jpg', '2024-04-28 14:51:47', '2024-04-28 14:51:47');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `name`, `file`, `created_at`, `updated_at`) VALUES
(2, 'Photographers', 'storage/files/1677661465.tool1.png', '2023-03-01 03:34:25', '2023-03-01 03:34:25'),
(3, 'Artists', 'storage/files/1677661514.tool2.png', '2023-03-01 03:35:14', '2023-03-01 03:35:14'),
(4, 'Illustrators', 'storage/files/1677661525.tool3.png', '2023-03-01 03:35:25', '2023-03-01 03:35:25'),
(5, 'Interior Designers', 'storage/files/1677661534.tool4.png', '2023-03-01 03:35:34', '2023-03-01 03:35:34'),
(6, 'Print Labs', 'storage/files/1677661543.tool5.png', '2023-03-01 03:35:43', '2023-03-01 03:35:43'),
(7, 'Photo Studios', 'storage/files/1677661554.tool6.png', '2023-03-01 03:35:54', '2023-03-01 03:35:54');

-- --------------------------------------------------------

--
-- Table structure for table `infodesks`
--

CREATE TABLE `infodesks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(255) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `infodesks`
--

INSERT INTO `infodesks` (`id`, `category`, `question`, `answer`, `created_at`, `updated_at`) VALUES
(12, 'privacy', 'Privacy Policy', '<p>We at Rallico recognize the importance of maintaining your privacy. We value your privacy and appreciate your trust in us. This Policy describes how we treat user information we collect on http://www.rallico.com and other offline sources. This Privacy Policy applies to current and former visitors to our website and to our online customers. By visiting and/or using our website, you agree to this Privacy Policy.</p>\r\n\r\n<p><span style=\"color:#3498db\"><span style=\"font-size:28px\"><strong>Information we Collect</strong></span></span><br />\r\n<strong>Contact information.</strong> We might collect your name, email, mobile number, phone number, street, city, state, pincode,&nbsp; country and ip address.<br />\r\n<strong>Payment and billing information</strong>. We might collect your billing name, billing address and payment method when you buy a ticket. We NEVER collect your credit card number or credit card expiry date or other details pertaining to your credit card on our website. Credit card information will be obtained and processed by our online payment partner CC Avenue.<br />\r\n<strong>Information you post.</strong> We collect information you post in a public space on our website or on a third-party social media site belonging to Bookmyseats.in.<br />\r\n<strong>Demographic information</strong>. We may collect demographic information about you, events you like, events you intend to participate in, tickets you buy, or any other information provided by your during the use of our website. We might collect this as a part of a survey also.<br />\r\n<strong>Other information.</strong> If you use our website, we may collect information about your IP address and the browser you&#39;re using. We might look at what site you came from, duration of time spent on our website, pages accessed or what site you visit when you leave us. We might also collect the type of mobile device you are using, or the version of the operating system your computer or device is running.<br />\r\n<strong>We collect information in different ways.</strong>We collect information directly from you. We collect information directly from you when you register for an event or buy tickets. We also collect information if you post a comment on our websites or ask us a question through phone or email.<br />\r\nWe collect information from you passively. We use tracking tools like Google Analytics, Google Webmaster, browser cookies and web beacons for collecting information about your usage of our website.<br />\r\nWe get information about you from third parties. For example, if you use an integrated social media feature on our websites. The third-party social media site will give us certain information about you. This could include your name and email address.</p>\r\n\r\n<p><span style=\"color:#3498db\"><span style=\"font-size:28px\"><strong>Use of your personal information</strong></span></span><br />\r\nWe use information to contact you: We might use the information you provide to contact you for confirmation of a purchase on our website or for other promotional purposes.<br />\r\nWe use information to respond to your requests or questions. We might use your information to confirm your registration for an event or contest.<br />\r\nWe use information to improve our products and services. We might use your information to customize your experience with us. This could include displaying content based upon your preferences.<br />\r\nWe use information to look at site trends and customer interests. We may use your information to make our website and products better. We may combine information we get from you with information about you we get from third parties.<br />\r\nWe use information for security purposes. We may use information to protect our company, our customers, or our websites.<br />\r\nWe use information for marketing purposes. We might send you information about special promotions or offers. We might also tell you about new features or products. These might be our own offers or products, or third-party offers or products we think you might find interesting. Or, for example, if you buy tickets from us we&#39;ll enroll you in our newsletter.<br />\r\nWe use information to send you transactional communications. We might send you emails or SMS about your account or a ticket purchase.<br />\r\nWe use information as otherwise permitted by law.<br />\r\n<span style=\"font-size:28px\"><span style=\"color:#3498db\"><strong>Sharing of information with third-parties</strong></span></span><br />\r\nWe will share information with third parties who perform services on our behalf. We share information with vendors who help us manage our online registration process or payment processors or transactional message processors. Some vendors may be located outside of India.<br />\r\nWe will share information with the event organizers. We share your information with event organizers and other parties responsible for fulfilling the purchase obligation. The event organizers and other parties may use the information we give them as described in their privacy policies.We will share information with our business partners. This includes a third party who provide or sponsor an event, or who operates a venue where we hold events. Our partners use the information we give them as described in their privacy policies.<br />\r\nWe may share information if we think we have to in order to comply with the law or to protect ourselves. We will share information to respond to a court order or subpoena. We may also share it if a government agency or investigatory body requests. Or, we might also share information when we are investigating potential fraud.<br />\r\nWe may share information with any successor to all or part of our business. For example, if part of our business is sold we may give our customer list as part of that transaction.<br />\r\nWe may share your information for reasons not described in this policy. We will tell you before we do this.</p>\r\n\r\n<p><span style=\"color:#3498db\"><span style=\"font-size:28px\"><strong>Cookie Policy</strong></span></span><br />\r\nA cookie is a small piece of data that a website asks your browser to store on your computer or mobile device. The cookie allows the website to &quot;remember&quot; your actions or preferences over time.Most Internet browsers support cookies; however, users can set their browsers to decline certain types of cookies or specific cookies. Further, users can delete cookies at any time.We use both first-party and third-party cookies on our website.First-party cookies are cookies issued from the&nbsp;<a href=\"https://www.shell.com/\">rallico.com</a>&nbsp;domain that are generally used to identify language and location preferences or render basic site functionality.Third-party cookies belong to and are managed by other parties, such as Shell business partners or service providers. These cookies may be required to render certain forms, such as the submission of a job application, or to allow for some advertising outside of the Shell website.<br />\r\n<strong>Session Cookies</strong><br />\r\nSession cookies are temporary cookies that are used to remember you during the course of your visit to the website, and they expire when you close the web browser.<br />\r\n<strong>Persistent Cookies</strong><br />\r\nPersistent cookies are used to remember your preferences within the website and remain on your desktop or mobile device even after you close your browser or restart your computer. We use these cookies to analyse user behavior to establish visit patterns so that we can improve our website functionality for you and others who visit our website(s). These cookies also allow us to serve you with targeted advertising and measure the effectiveness of our site functionality and advertising.<br />\r\nYou can choose to reject or block all or specific types of cookies set by virtue of your visit to a Shell website by clicking on the cookie preferences on our website(s). You can change your preferences for Shell websites and/or the websites of any third party suppliers by changing your browser settings. Please note that most browsers automatically accept cookies. Therefore, if you do not wish cookies to be used, you may need to actively delete or block the cookies.<br />\r\nIf you reject the use of cookies, you will still be able to visit our websites but some of the functions may not work correctly. You may also visit&nbsp;<a href=\"http://www.allaboutcookies.org/\" target=\"_blank\">www.allaboutcookies.org</a>&nbsp;for details on how to delete or reject cookies and for further information on cookies generally. By using our website without deleting or rejecting some or all cookies, you agree that we can place those cookies that you have not deleted or rejected on your device.<br />\r\n<strong>Email Opt-Out</strong><br />\r\nYou can opt out of receiving our marketing emails. To stop receiving our promotional emails, please email unsubscriber@bookmyseats.in. It may take about ten days to process your request. Even if you opt out of getting marketing messages, we will still be sending you transactional messages through email and SMS about your purchases<br />\r\n<span style=\"color:#3498db\"><span style=\"font-size:28px\"><strong>Third party sites</strong></span></span><br />\r\nIf you click on one of the links to third party websites, you may be taken to websites we do not control. This policy does not apply to the privacy practices of those websites. Read the privacy policy of other websites carefully. We are not responsible for these third party sites.<br />\r\n<strong>Updates to this policy</strong><br />\r\nThis Privacy Policy was last updated on 12.05.2024. From time to time we may change our privacy practices. We will notify you of any material changes to this policy as required by law. We will also post an updated copy on our website. Please check our site periodically for updates.</p>\r\n\r\n<p>&nbsp;</p>', '2024-04-05 15:52:33', '2024-04-05 23:05:49'),
(14, 'terms', 'Terms of Use', '<p>Welcome to Rallico LLP. You may order prints from Rallico by sending digital images to us and use of this Service constitutes your agreement to be bound by these Terms. The management and the use of the digital image which you uploaded are entrusted to Rallico LLP.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>Service Availability</strong></span></span><br />\r\nThe Service is available only to residence in India for its fulfillment at Rallico LLP &nbsp;in INDIA. The Service allows rallico.com print, delivery and online payment to us. The management and the use of the digital image which you uploaded are entrusted to Rallico LLP.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>Payment</strong></span></span><br />\r\nBy agreeing to pay for prints upon ordering, you are acknowledging your responsibility to fulfill payment before the prints can be made. This ensures that the printing process will not be delayed and that the prints can be produced in a timely manner. Without paying for the prints upfront, will resulting in a delay or cancellation of your prints.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>Ownership of Images</strong></span></span><br />\r\nRallico LLP acknowledges that users uploading digital images retain full ownership and copyright of their respective content. Rallico LLP solely acts as a service provider, facilitating the printing and processing of images based on user instructions. At no point does Rallico LLP claim ownership or any rights to the images provided by users. Users are responsible for ensuring that they have the legal right to copy and utilize each image they submit for printing through our Service.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>AI Generated Images</strong></span></span><br />\r\nWe like printing AI-created pictures, but we might not print images with identifiable people or politically-driven content.<br />\r\nExample:&nbsp;At our printing company, we utilize AI technology to generate fascinating and unique images. However, we have a policy of not printing pictures that feature recognizable individuals or anything related to political matters. For instance, if someone requests a printout of an AI-generated image showcasing a stunning landscape or abstract art, we would happily fulfill the request. However, if the image contains identifiable faces or symbols associated with political ideologies, we would decline the printing job.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>Your Responsibility</strong></span></span><br />\r\nYou must have the legal right to copy each image that you order. Photographs obtained from websites or print publications may be protected by copyright and should not be sent to Rallico. You agree NOT to use the Service:<br />\r\nfor any illegal or improper purpose;<br />\r\nto upload any material that is obscene, indecent, offensive, blasphemous, pornographic, illegal, threatening, menacing, abusive, harmful, an invasion of privacy or publicity rights, defamatory, libelous, vulgar, or otherwise objectionable;<br />\r\nto upload any material that you do not have a right to transmit under any contractual or fiduciary relationship or which infringes any copyright, trade mark, patent or other intellectual property right or other right of any third party including but not limited to Rallico LLP;<br />\r\nto harm minors in any way, including, but not limited to, content that is indecent, violates Act on Promotion of Information and Communication Network Utilization and Information Protection, etc., Juvenile Justice Act etc<br />\r\nto upload any material which is likely to cause harm to Rallico LLP or anyone else&rsquo;s computer system, including but not limited to that which contains any virus, code, worm, data or other files or programs designed to damage or allow unauthorized access to the Service which may cause any defect, error, malfunction or corruption to the Service;<br />\r\nto interfere with or disrupt this Service or servers or networks connected to this Service, or to disobey any requirements, procedures, policies or regulations of networks connected to this Service; or<br />\r\nto provide any information to Rallico LLP that is false or misleading, that attempts to hide your identity or that you do not have the right to disclose.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>Damaged Product</strong></span></span><br />\r\nIf you received a damaged product, please notify us immediately for assistance. Please send us an email with pictures to info@rallico.com so we can submit a claim to our shipping provider. PLEASE SAVE ALL YOUR ORIGINAL PACKAGING. Once we receive the pictures we will immediately put your re-print into production.&nbsp;Please check the Refund policy&nbsp;</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>Product Limitations</strong></span></span><br />\r\nMetal prints are a popular choice for displaying photographs due to their sleek and modern appearance. However, the process of creating these prints involves a transfer process where the image is transferred onto the metal surface using heat. This method may result in variations in color and contrast, making it difficult to guarantee perfect results every time. This is because there are no ICC profiles available for metal prints, which would ensure accurate color representation. As a result, the final product may differ slightly from the original image.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>Cancellation</strong></span></span><br />\r\nOnce the payment is transferred for your desired print, we will begin the production process within 24 hours. We understand that plans can change and circumstances may arise, which is why we offer a cancellation policy within 12 hours of payment transfer.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>TAT</strong></span></span><br />\r\nAt Rallico LLP, we understand that time is of the essence when it comes to fulfilling orders for our customers. That&#39;s why we strive to take your orders as quickly as possible and ensure that standard orders are shipped within 10 working days. However, we do acknowledge that during festive holidays, there may be a delay in processing and shipping orders due to high demand and logistical constraints.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>Advertising and Promotions</strong></span></span><br />\r\nWe take great pride in our work and are always looking for ways to showcase it to a wider audience. As part of our order process, we may ask for permission to take videos or photos of the finished product to share on our social media channels, website, or events. We believe this is a great way to not only promote our business but also highlight the high-quality work that our customers receive.<br />\r\nWe understand the importance of giving credit where credit is due, and we promise to always credit the customer for their contribution. Furthermore, we respect our customers&#39; privacy and always make sure to inform them before conducting any promotions or sharing their work on any advertising channels. We value our relationships with our customers and want to make sure they are comfortable with any use of their work. By showcasing our printing work through various channels, we hope to continue to grow and reach new audiences, while also giving recognition to our valued customers.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>Copyright</strong></span></span><br />\r\nAll copyright, trademarks and all other intellectual property rights in the Website and its content (including without limitation the Website design, text, graphics and all software and source codes connected with the Website) are owned by or licensed to Rallico or otherwise used by Rallico&nbsp; as permitted by law.<br />\r\n&nbsp;In accessing the Website you agree that you will access the content solely for your personal, non-commercial use. None of the content may be downloaded, copied, reproduced, transmitted, stored, sold or distributed without the prior written consent of the copyright holder. This excludes the downloading, copying and/or printing of pages of the Website for personal, non-commercial home use only.</p>\r\n\r\n<p><span style=\"font-size:24px\"><span style=\"color:#00b0f0\"><strong>Waiver</strong></span></span><br />\r\nIf you breach these Terms of Use and we take no action, we will still be entitled to use our rights and remedies in any other situation where you breach these Terms of Use.</p>\r\n\r\n<p><span style=\"font-size:24px\"><strong><span style=\"color:#00b0f0\">Governing Law</span></strong></span><br />\r\nThese Terms of use shall be governed by and construed in accordance with the law of India and you hereby submit to the exclusive jurisdiction of the Mumbai courts.</p>\r\n\r\n<p>&nbsp;</p>', '2024-04-06 11:19:41', '2024-04-06 15:08:47'),
(15, 'returns', 'Conditions of Return', '<p>In the case wherein the print received by you are damaged because of shipping you are requested to mail us with photos of the damaged print to <a href=\"mailto:info@rallico.com\">info@rallico.com</a><br />\r\nWe will replace the print and ship back to you. Please note this can be only done once we receive the print back in the same packaging.<br />\r\nWe will scheduke a pick from the same address that the print has been shipped to and a replacement will be in process on the prints are recevied( Please note the image cannot be changed )</p>\r\n\r\n<p>&nbsp;</p>', '2024-04-06 16:05:19', '2024-04-06 16:07:44'),
(17, 'clean', 'Cleaning Metal Prints', '<p>To properly and safely clean a metal print, use a streak-free cleaning solution and a non-abrasive cloth to remove fingerprints and smudges. Wipe from the middle of the print towards the edge to ensure your metal print is streak and dirt free. To do this your require a Mico Fiber Cloth and a Cleaning agent.<br />\r\n<span style=\"color:#3498db\"><strong><span style=\"font-size:18px\">Micro Fiber Cloth</span></strong></span><br />\r\nWhen selecting a cloth the most important thing to keep in mind is to choose a cloth that will not smudge the surface of the print or leave dirt particles behind. Microfiber and lint-free cloths are excellent options as they are designed not to leave behind particles. Non-abrasive cloths such as this can be found on Amazon or at your local supermarket. Likewise, ensure there are no small rocks or other material that may be dragged across the surface of the print when cleaning to avoid scratching it.<br />\r\nAvoid using hand towels, paper towels, or tissues to clean the surface of your print; doing so will leave unwanted streaks and lint particles.<br />\r\n<span style=\"color:#3498db\"><span style=\"font-size:18px\"><strong>Cleaning Solutions</strong></span></span><br />\r\nFor a cleaning solution, the most important part of selecting your solution of choice is to use one that will not damage the color nor metal itself. There are several options that accomplish this, as seen below:<br />\r\n<strong>Water </strong>&ndash; Water is a quick and easy solution for cleaning surface dirt from the metal print, but typically leaves streaks or smudges.<br />\r\n<strong>Glass cleaner</strong> &ndash; any streak-free glass cleaner works for cleaning off surface dirt and fingerprints.<br />\r\n<strong>Isopropyl (rubbing) alcohol</strong> &ndash; use a small amount of isopropyl alcohol with a non-abrasive cloth to clean fingerprints off of your metal print. The alcohol dries streak free, leaving your print shiny and new looking.<br />\r\nDo not use bleach or heavy duty cleaning solution as they could damage the surface of your print.</p>', '2024-04-06 18:47:49', '2024-04-06 18:57:18'),
(19, 'about', '.', '<p><span style=\"color:#3498db\"><span style=\"font-size:20px\"><strong>How are Rallico HD Metal Prints made?</strong></span></span><br />\r\nAll metal prints are manufactured in India. We produce our own sublimation blanks through our own coatings. We do not source any of our products from China, as their prints are cheap quality and will see erosion and bubbles forming in few months.<br />\r\nOur prints are created through dye sublimation process wherein the inks are infused into the coatings through transfer at heat of 200 degrees forming a long lasting bond with the metal.</p>\r\n\r\n<p><span style=\"color:#3498db\"><span style=\"font-size:20px\"><strong>What is the thickness of these metal prints?</strong></span></span><br />\r\n1.22 MM</p>\r\n\r\n<p><span style=\"color:#3498db\"><span style=\"font-size:20px\"><strong>Which inks do you use for printing ?</strong></span></span><br />\r\nWe only use Genuine Epson Sublimation Ink. Epson UltraChrome DS is a specially-formulated dye-sublimation ink, producing outstanding images with vibrant colors, intense blacks, sharp contours, and smooth gradations</p>\r\n\r\n<p><span style=\"color:#3498db\"><span style=\"font-size:20px\"><strong>Do the prints need framing ?</strong></span></span><br />\r\nRallico HD Metal Prints do not require any framing or glass protection since the coating used for tough and chemical resistant as well.</p>\r\n\r\n<p><span style=\"color:#3498db\"><span style=\"font-size:20px\"><strong>Are the prints heavy ?</strong></span></span><br />\r\nOur Metal used is Aluminum which is the lightest and Aluminum fa&ccedil;ade elements have a lifetime of&nbsp;at least 75 years&nbsp;and a minimum of 95% can be recovered through recycling.</p>\r\n\r\n<p><span style=\"color:#3498db\"><span style=\"font-size:20px\"><strong>What is the biggest size we can print?</strong></span></span><br />\r\nThe biggest print we make is 30 x 20 Inches.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>&nbsp;</p>', '2024-04-07 14:30:53', '2024-04-07 14:33:26'),
(20, 'format', 'Our products range from various categories. All sizes are in inches', '<p>&nbsp;</p>\r\n\r\n<p><span style=\"font-size:18px\"><span style=\"color:#3498db\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><strong><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\">Single</span></strong></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><strong><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\"><span style=\"font-size:14px\">Landscape Orientation</span> </span></span></span></strong></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">12 x 9 inches</span></span></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">18 x 12 inches</span></span></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">24 x 16 inches</span></span></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">30 x 20&nbsp;inches</span></span></span></span></span></p>\r\n\r\n<p><span style=\"font-size:14px\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><strong><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">Panaroma</span></span></strong></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">30 x 10&nbsp;inches</span></span></span></span></span></p>\r\n\r\n<hr />\r\n<p><span style=\"font-size:18px\"><span style=\"color:#3498db\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><strong><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\">Split Panels </span></strong></span></span></span><br />\r\n<span style=\"font-size:14px\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><strong><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">Grid 1</span></span></strong></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">12 x 9&nbsp;inches</span></span></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">5.5 x 5.5&nbsp;inches&nbsp;</span></span></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">5.5 x 5.5&nbsp;inches</span></span></span></span></span></p>\r\n\r\n<p><span style=\"font-size:14px\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><strong><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">Grid 2</span></span></strong></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">18 x 12&nbsp;inches</span></span></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">5.5 x 5.5&nbsp;inches</span></span></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">5.5 x 5.5&nbsp;inches</span></span></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">5.5 x 5.5&nbsp;inches</span></span></span></span></span></p>\r\n\r\n<hr />\r\n<p><span style=\"font-size:18px\"><span style=\"color:#3498db\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><strong><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\">Cubicals ( Set of 4 )</span></strong></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">10 x 10 inches&nbsp;</span></span></span></span></span></p>\r\n\r\n<hr />\r\n<p><span style=\"font-size:18px\"><span style=\"color:#3498db\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><strong><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\">Memory Wall ( Set of 4 )</span></strong></span></span></span><br />\r\n<span style=\"font-size:11pt\"><span style=\"font-family:Calibri,&quot;sans-serif&quot;\"><span style=\"font-size:9.0pt\"><span style=\"font-family:&quot;Tahoma&quot;,&quot;sans-serif&quot;\"><span style=\"color:black\">9 x 7 inches</span></span></span></span></span></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>&nbsp;</p>', '2024-04-07 14:50:22', '2024-04-07 20:43:25'),
(21, 'hanging', 'Hanging Instructions', '<p>&nbsp;</p>\r\n\r\n<p><span style=\"font-size:18px\"><span style=\"color:#3498db\"><strong>Understanding our backing mount.</strong></span></span><br />\r\nWe have a very rigid mounting done at the back of the metal print which 1 inch thick and provides your print with a depth and sturdiness as you mount it to your wall.<br />\r\n<strong><span style=\"font-size:14px\">We have 2 options to mount metal prints to your wall.</span></strong><br />\r\n<strong><span style=\"font-size:18px\"><span style=\"color:#3498db\">Adhesive Stickies with Velcro Backing ( No Nails to your walls )&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</span></span></strong><br />\r\nCheck the wall you would like to place your print onto. Once you have decided just peel the stickers from the back of your print and attach it to the wall and hold the prints for 20 seconds with pressure. Make sure your hands are clean while doing so. These can be applied to all surfaces but make sure your paints are good.</p>\r\n\r\n<p><span style=\"color:#3498db\"><span style=\"font-size:18px\"><strong>Nail to your wall</strong></span></span><br />\r\nAs per the size of the print it is up to you is require 1 or 2 nails to be screwed on to your wall. Just ensure nails are in the straight line to avoid imbalance. Once the nails are placed just hook it to the back of your print.</p>', '2024-04-07 15:07:29', '2024-04-07 15:08:29'),
(22, 'shipping', 'Shipping and Delivery', '<p><span style=\"font-size:18px\"><span style=\"color:#3498db\"><strong>How much do you charge for shipping?</strong></span><br />\r\nShipping is FREE for all orders</span></p>\r\n\r\n<p><span style=\"font-size:18px\"><span style=\"color:#3498db\"><strong>How long will it take for my package to arrive?</strong></span><br />\r\nWe ship out of Mumbai .Once you receive a tracking number, it can take anywhere from 1 to 7 days to arrive via Ground shipping based on your location. Ground Shipping includes Saturday as a delivery day for home addresses.</span></p>\r\n\r\n<p><span style=\"font-size:18px\"><span style=\"color:#3498db\"><strong>I want a faster shipping to be done, how can we do that.</strong></span><br />\r\nFor faster shipping we do by air, the expenses need to be borne by the customer.&nbsp;Shipping charges are based on destination.</span></p>\r\n\r\n<p><span style=\"font-size:18px\"><span style=\"color:#3498db\"><strong>Can I ship my order to multiple addresses?</strong></span><br />\r\nRallico ships to one address per order.</span></p>\r\n\r\n<p><span style=\"font-size:18px\"><span style=\"color:#3498db\"><strong>Can I combine shipping between orders?</strong></span><br />\r\nWe cannot combine shipping for multiple orders.</span></p>\r\n\r\n<p>&nbsp;</p>', '2024-05-05 12:08:39', '2024-05-05 12:12:41');

-- --------------------------------------------------------

--
-- Table structure for table `memory-wall`
--

CREATE TABLE `memory-wall` (
  `id` bigint(11) NOT NULL,
  `sec_one_heading` longtext DEFAULT NULL,
  `sec_one_sub_heading` longtext DEFAULT NULL,
  `sec_one_video` longtext DEFAULT NULL,
  `sec_two_heading` longtext DEFAULT NULL,
  `sec_two_image` varchar(255) DEFAULT NULL,
  `sec_three_heading` longtext DEFAULT NULL,
  `sec_three_sub_heading` longtext DEFAULT NULL,
  `sec_three_steps` longtext DEFAULT NULL,
  `sec_three_image` varchar(255) DEFAULT NULL,
  `sec_four_heading` longtext DEFAULT NULL,
  `sec_four_sub_heading` longtext DEFAULT NULL,
  `sec_four_video` varchar(255) DEFAULT NULL,
  `sec_four_image1` varchar(255) DEFAULT NULL,
  `sec_four_image2` varchar(255) DEFAULT NULL,
  `sec_five_heading` longtext DEFAULT NULL,
  `sec_five_after_image` varchar(255) DEFAULT NULL,
  `sec_five_before_image` varchar(255) DEFAULT NULL,
  `sec_six_heading` longtext DEFAULT NULL,
  `sec_six_video` varchar(255) DEFAULT NULL,
  `sec_seven_heading` longtext DEFAULT NULL,
  `sec_seven_video` varchar(255) DEFAULT NULL,
  `sec_seven_description` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `memory-wall`
--

INSERT INTO `memory-wall` (`id`, `sec_one_heading`, `sec_one_sub_heading`, `sec_one_video`, `sec_two_heading`, `sec_two_image`, `sec_three_heading`, `sec_three_sub_heading`, `sec_three_steps`, `sec_three_image`, `sec_four_heading`, `sec_four_sub_heading`, `sec_four_video`, `sec_four_image1`, `sec_four_image2`, `sec_five_heading`, `sec_five_after_image`, `sec_five_before_image`, `sec_six_heading`, `sec_six_video`, `sec_seven_heading`, `sec_seven_video`, `sec_seven_description`, `created_at`, `updated_at`) VALUES
(1, 'Memory Wall', 'Discover your mobile clicked photos turn into metal prints', '1714217347.mp4', 'Now turn your mobile clicked photos to awesome Metal prints', '1714217809.jpg', 'Discover your old photos turn to metal prints', 'Relive your old printed photos and walk down the memory lane by transforming them into Metal Prints.', '<ul>\r\n                    <li>Scan your hard copy photos via  Google Photo Scan ( Free at Playstore )</li>\r\n                    <li>Scan and send us the digital files.</li>\r\n                    <li>We enhance your photos through our AI Softwares.</li>\r\n                    <li>We print to metal and deliver at your doorstep.</li>\r\n                </ul>', '1714219667.jpg', 'Easy Scanning through<br> Google Photo Scan', 'Scan your old printed photos', '1714220792.mp4', '1714222678.png', '1714220792.png', 'Through our Premium AI Software tools we enhance your photos providing them more detail and sharpness.', '1714221263.jpg', NULL, 'Make your Memory Wall', '1714221984.mp4', 'Commercials', '1714222367.mp4', '<h3>10 x 8 Inches</h3>\r\n<p><b>Set of 4 Pannels</b></p><br>\r\n<p><b>INR 3,850/-</b><br>Charges include GST rates</p><br>\r\n<p><b>Free Shipping across India</b></p><br>\r\n<p>Extra additonal pannel cost 950 Rs each</p>', NULL, '2024-05-05 17:47:54');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(6, '2023_02_27_130907_create_settings_table', 2),
(7, '2023_02_27_164909_create_pages_table', 3),
(8, '2018_01_01_000000_create_subscribers_table', 4),
(9, '2023_02_27_172620_create_contacts_table', 5),
(11, '2023_02_28_034058_create_promemberreg_table', 6),
(13, '2023_02_28_104449_add_fields_to_paged', 7),
(14, '2023_03_01_064659_create_sliders_table', 8),
(15, '2023_03_01_084133_create_galleries_table', 9),
(16, '2023_03_01_094956_create_experiences_table', 10),
(17, '2023_03_02_070125_create_prices_table', 11),
(18, '2023_03_09_135540_create_infodesks_table', 12);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_id` varchar(255) NOT NULL,
  `section_name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `p_ordr` int(11) NOT NULL,
  `ordr` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `page_id`, `section_name`, `type`, `value`, `p_ordr`, `ordr`, `created_at`, `updated_at`) VALUES
(1, 'home', 'banner-video', 'video', '154983859_20230324112807_metal-prints-by-lindsay-rapp_E5iMC8ni.mp4', 1, 4, NULL, '2023-03-24 18:30:29'),
(2, 'metal-print', 'banner-video', 'video', '527211559_20240323031311_hd-aluminum-metal-prints-40-visuals_amCxDkiL.mp4', 2, 4, NULL, '2025-03-12 14:12:17'),
(3, 'price', 'banner-image', 'image', '1117044965_20230228093838_gif-image.png', 3, 4, NULL, '2023-02-28 04:08:38'),
(4, 'pro-member', 'Be-a-Pro-Member', 'text-area', 'If you plan to make several prints in a year or if you are: Artist, Reseller, Earning revenue from art or photography, Placing regular order. Then you should sign up for a Pro Account. You will get discount, access to a dedicated designer who you can contact anytime for order status and printing process.', 4, 4, NULL, '2024-03-25 12:00:43'),
(5, 'contact', 'banner-image', 'image', '1176518032_20230228092657_contact-banner.png', 5, 4, NULL, '2024-03-22 17:49:59'),
(6, 'contact', 'logo', 'image', '199773527_20240322104959_LOGO CONTACT US.png', 5, 5, NULL, '2024-03-22 17:49:59'),
(7, 'contact', 'text', 'text-area', 'Use our contact form so we can process your request with the utmost attention. This will help us better understand you request.', 5, 6, NULL, '2024-03-22 17:49:59'),
(13, 'home', 'HD-Metal-Prints', 'text-area', 'Through the Dye Sublimation process using Epson Chrome Ink technology the ink directly infused to the aluminum giving your prints rich and detailed pictures. Rallico HD Metal Prints stands out to any other print in the market giving exceptional results to photographers and Artists who want their works to be displayed in the best possible outcome.', 1, 5, NULL, '2023-03-24 18:30:29'),
(14, 'home', 'HD-Metal-Prints-Video', 'video', '430490498_20230324112926_hd-metal-sublimation-prints-chromaluxe-photo-panel_uIBtges6.mp4', 1, 6, NULL, '2023-03-24 18:30:29'),
(15, 'home', 'Unmatched-Color-Vibrance', 'text-area', 'Images printed on Rallico HD Metal Prints provides visuals with pure blacks and vibrant Colors which pop out and gives an immersive look. The prints brings together wide color gamut with awesome saturation, hue and brightness to every color displayed in exquisite detail, revealing subtle shades and differences that you can usually only see in real life.', 1, 7, NULL, '2023-03-24 18:30:29'),
(16, 'home', 'Unmatched-Color-Vibrance-Video', 'video', '1906157243_20230324112926_hd-aluminum-metal-prints-40-visuals_amCxDkiL.mp4', 1, 8, NULL, '2023-03-24 18:30:29'),
(17, 'home', 'Amazing-Wall-Displays-Interiors', 'text-area', 'Rallico HD Metal Print is awesome for your interiors giving your walls great attention and gives a rich look to your aesthetics. Our Metal Prints can enhance your living space, studios; lobby’s improving your residential or commercial environment. Our prints are easy to install in quick times. We have different sizes to choose from and work from great artists and photographers that can help you curate your interiors from a variety of options.', 1, 9, NULL, '2023-03-24 18:30:29'),
(18, 'home', 'Amazing-Wall-Displays-Interiors-Video', 'video', '1370195873_20230324113029_hd-metal-sublimation-prints-chromaluxe-photo-panel_769vqPCD.mp4', 1, 10, NULL, '2023-03-24 18:30:29'),
(19, 'home', 'Printing-your-photos', 'image', '1256681133_20230228111555_printing-img.png', 1, 11, NULL, '2023-03-24 18:30:29'),
(20, 'home', 'Visually-Transfixed-Video', 'video', '1247460497_20230324113029_hd-metal-sublimation-prints-chromaluxe-photo-panel_Yg8xIuBt.mp4', 1, 12, NULL, '2023-03-24 18:30:29'),
(21, 'metal-print', 'Intro-HD-Metal-Prints', 'text-area', 'Through the Dye Sublimation process using Epson Chrome Ink technology the ink directly infused to the aluminum giving your prints rich and detailed pictures. Rallico HD Metal Prints stands out to any other print in the market giving exceptional results to photographers and Artists who want their works to be displayed in the best possible outcome.', 2, 4, NULL, '2025-03-12 14:12:17'),
(22, 'metal-print', 'HD-Metal-Prints-image', 'image', '1967370529_20230228131325_intro.png', 2, 5, NULL, '2025-03-12 14:12:17'),
(23, 'metal-print', 'HD-Metal-Prints-Video', 'video', '784939103_20240323031751_InShot_20230301_150842721.mp4', 2, 6, NULL, '2025-03-12 14:12:17'),
(24, 'metal-print', 'Easy-Hanging', 'text-area', 'Our hardware on the back makes hanging your picture easy and safe. Depending on the size of your picture, different wall-mounts will be included in the price. Of course, you can also choose to have your picture made without the attached hardware. All our hanging systems can be used with gallery rails.', 2, 7, NULL, '2025-03-12 14:12:17'),
(25, 'metal-print', 'Easy-Hanging-video-poster', 'image', '118990272_20230228131606_poster.jpg', 2, 8, NULL, '2025-03-12 14:12:17'),
(26, 'metal-print', 'Easy-Hanging-Video', 'video', '90927044_20230228131606_video.mp4', 2, 9, NULL, '2025-03-12 14:12:17'),
(27, 'metal-print', 'Rounded-Edges-Banner', 'image', '1071751688_20230228131606_gif-image.png', 2, 10, NULL, '2025-03-12 14:12:17'),
(28, 'metal-print', 'Rounded-Edges', 'text-area', 'We take great care in ensuring the safety and satisfaction of our customers. That\'s why all of our print corners are rounded, providing a smooth finish to avoid any potential sharp contact when handling your prints. We understand the importance of attention to detail and want to ensure that you not only receive high-quality prints, but also a pleasant experience when handling them. Our rounded corners not only provide a sleek and polished look, but also prioritize the safety and comfort of our customers.', 2, 11, NULL, '2025-03-12 14:12:17'),
(29, 'metal-print', 'Rounded-Edges-image', 'image', '74052595_20230228131657_edge-img.png', 2, 12, NULL, '2025-03-12 14:12:17'),
(30, 'metal-print', 'No-Framing', 'text-area', 'Our hardware on the back makes hanging your picture easy and safe. Depending on the size of your picture, different wall-mounts will be included in the price. Of course, you can also choose to have your picture made without the attached hardware. All our hanging systems can be used with gallery rails.', 2, 13, NULL, '2025-03-12 14:12:17'),
(31, 'metal-print', 'No-Framing-Video', 'video', '2047844935_20230228131657_video.mp4', 2, 14, NULL, '2025-03-12 14:12:17'),
(32, 'metal-print', 'RALLICOTM-eXPERIENCE', 'text-area', 'Our hardware on the back makes hanging your picture easy and safe. Depending on the size of your picture, different wall-mounts will be included in the price. Of course, you can also choose to have your picture made without the attached hardware. All our hanging systems can be used with gallery rails.', 2, 15, NULL, '2025-03-12 14:12:17'),
(33, 'contact', 'Titla', 'text', 'Contact Us', 5, 1, NULL, '2024-03-22 17:49:59'),
(34, 'contact', 'Meta-tags', 'text', 'Contact Us', 5, 2, NULL, '2024-03-22 17:49:59'),
(35, 'contact', 'Meta-Description', 'text-area', 'Contact Rallico HD Metal Prints', 5, 3, NULL, '2024-03-22 17:49:59'),
(36, 'home', 'Titla', 'text', 'HD Metal Prints', 1, 1, NULL, '2023-03-24 18:30:29'),
(37, 'home', 'Meta-tags', 'text', 'HD Metal Prints', 1, 2, NULL, '2023-03-24 18:30:29'),
(38, 'home', 'Meta-Description', 'text-area', 'High Definition Metal Printing', 1, 3, NULL, '2023-03-24 18:30:29'),
(39, 'metal-print', 'Titla', 'text', 'HD Metal Prints', 2, 1, NULL, '2025-03-12 14:12:17'),
(40, 'metal-print', 'Meta-tags', 'text', 'HD Metal Prints', 2, 2, NULL, '2025-03-12 14:12:17'),
(41, 'metal-print', 'Meta-Description', 'text-area', 'High Definition Metal Prints', 2, 3, NULL, '2025-03-12 14:12:17'),
(42, 'print', 'Titla', 'text', '', 2, 1, NULL, NULL),
(43, 'print', 'Meta-tags', 'text', '', 2, 2, NULL, NULL),
(44, 'print', 'Meta-Description', 'text-area', '', 2, 3, NULL, NULL),
(45, 'pro-member', 'Titla', 'text', 'Pro Member', 4, 1, NULL, '2024-03-25 12:00:43'),
(46, 'pro-member', 'Meta-tags', 'text', 'Pro Member', 4, 2, NULL, '2024-03-25 12:00:43'),
(47, 'pro-member', 'Meta-Description', 'text-area', 'Pro Member, Metal Prints', 4, 3, NULL, '2024-03-25 12:00:43'),
(48, 'information-desk', 'Titla', 'text', 'Information', 6, 1, NULL, '2024-03-22 17:52:59'),
(49, 'information-desk', 'Meta-tags', 'text', 'Information', 6, 2, NULL, '2024-03-22 17:52:59'),
(50, 'information-desk', 'Meta-Description', 'text-area', 'Information', 6, 3, NULL, '2024-03-22 17:52:59'),
(51, 'cubicals', 'Titla', 'text', 'Cubicals', 7, 1, NULL, '2023-03-11 09:05:24'),
(52, 'cubicals', 'Meta-tags', 'text', 'Cubicals', 7, 2, NULL, '2023-03-11 09:05:24'),
(53, 'cubicals', 'Meta-Description', 'text-area', 'Cubicals', 7, 3, NULL, '2023-03-11 09:05:24'),
(54, 'split-pannels', 'Titla', 'text', 'Split panels', 8, 1, NULL, '2024-04-07 22:11:34'),
(55, 'split-pannels', 'Meta-tags', 'text', 'Split panels', 8, 2, NULL, '2024-04-07 22:11:34'),
(56, 'split-pannels', 'Meta-Description', 'text-area', 'Split panels', 8, 3, NULL, '2024-04-07 22:11:34'),
(57, 'split-pannels', 'Banner-Video', 'video', '2098692053_20240407151134_InShot_20240407_202326541.mp4', 8, 4, NULL, '2024-04-07 22:11:34'),
(58, 'split-pannels', 'Introduction-Text', 'text-area', 'Rallico Split Panels Systems are all made from HD Metal Prints. They are excellent to preserve your memories on the walls and if you more photos you can print and assemble them the way you want it. It is also an excellent gifting product as well.', 8, 5, NULL, '2024-04-07 22:11:34'),
(59, 'split-pannels', 'Grid-1', 'video', '2034037870_20230311141822_video.mp4', 8, 6, NULL, '2024-04-07 22:11:34'),
(60, 'split-pannels', 'Grid-2', 'video', '198880052_20230311141822_video.mp4', 8, 7, NULL, '2024-04-07 22:11:34'),
(61, 'split-pannels', 'Grid-3', 'video', '187854214_20230311141822_video.mp4', 8, 8, NULL, '2024-04-07 22:11:34'),
(62, 'split-pannels', 'Easy-Installation', 'video', '573622392_20230311141822_video.mp4', 8, 9, NULL, '2024-04-07 22:11:34'),
(63, 'cubicals', 'Banner-Video', 'video', '1373210629_20230311143524_video.mp4', 7, 4, NULL, '2023-03-11 09:05:24'),
(64, 'cubicals', 'Introduction-Text', 'text-area', 'Through the Dye Sublimation process using Epson Chrome Ink technology the ink directly infused to the aluminum giving your prints rich and detailed pictures. Rallico HD Metal Prints stands out to any other print in the market giving exceptional results to photographers and Artists who want their works to be displayed in the best possible outcome.', 7, 5, NULL, '2023-03-11 09:05:24'),
(65, 'cubicals', 'Set-of-4-cubicals-text', 'text', 'Set of 4 Cubicals Rallico HD Metal', 7, 6, NULL, '2023-03-11 09:05:24'),
(66, 'cubicals', 'Set-of-4-cubicals-video', 'video', '1330055777_20230311143524_video.mp4', 7, 7, NULL, '2023-03-11 09:05:24'),
(67, 'cubicals', 'Set-of-6-cubicals-text', 'text', 'Set of 6 Cubicals Rallico HD Metal', 7, 8, NULL, '2023-03-11 09:05:24'),
(68, 'cubicals', 'Set-of-6-cubicals-video', 'video', '793959341_20230311143524_video.mp4', 7, 9, NULL, '2023-03-11 09:05:24'),
(69, 'cubicals', 'Set-of-8-cubicals-text', 'text', 'Set of 8 Cubicals Rallico HD Metal', 7, 10, NULL, '2023-03-11 09:05:24'),
(70, 'cubicals', 'Set-of-8-cubicals-video', 'video', '990048265_20230311143524_video.mp4', 7, 11, NULL, '2023-03-11 09:05:24'),
(71, 'cubicals', 'Easy-Installation', 'video', '45329110_20230311143524_video.mp4', 7, 12, NULL, '2023-03-11 09:05:24');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prices`
--

CREATE TABLE `prices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(255) NOT NULL,
  `size` varchar(255) NOT NULL,
  `old_price` int(11) NOT NULL,
  `new_price` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prices`
--

INSERT INTO `prices` (`id`, `category`, `size`, `old_price`, `new_price`, `created_at`, `updated_at`) VALUES
(9, 'promember', '36 x 46', 9800, 8300, '2023-03-02 02:15:18', '2023-03-02 02:15:18'),
(10, 'promember', '30 x 40', 7200, 6100, '2023-03-02 02:15:31', '2023-03-02 02:15:31'),
(12, 'promember', '24 x 36', 4850, 4000, '2023-03-02 02:16:12', '2023-03-02 02:16:12'),
(13, 'promember', '20 x 30', 3800, 3200, '2023-03-02 02:16:22', '2023-03-02 02:16:22'),
(33, 'Portraits', '10 x 10', 0, 875, '2025-03-13 22:42:35', '2025-03-13 22:42:35'),
(34, 'Landscapes', '36 x 24', 0, 5275, '2025-03-13 22:43:03', '2025-03-13 22:43:03'),
(35, 'Landscapes', '30 x 20', 0, 3875, '2025-03-13 22:43:25', '2025-03-13 22:43:25'),
(36, 'Landscapes', '24 x 16', 0, 2950, '2025-03-13 22:44:02', '2025-03-13 22:44:02'),
(37, 'Landscapes', '21 x 14', 0, 2375, '2025-03-13 22:44:27', '2025-03-13 22:44:27'),
(38, 'Landscapes', '18 x 12', 0, 1780, '2025-03-13 22:44:48', '2025-03-13 22:44:48'),
(39, 'Landscapes', '12 x 8', 0, 975, '2025-03-13 22:45:07', '2025-03-13 22:45:07');

-- --------------------------------------------------------

--
-- Table structure for table `pro_member_regs`
--

CREATE TABLE `pro_member_regs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `profession` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `same_address` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pro_member_regs`
--

INSERT INTO `pro_member_regs` (`id`, `name`, `email`, `profession`, `mobile`, `state`, `city`, `address`, `pincode`, `gender`, `birthdate`, `same_address`, `created_at`, `updated_at`) VALUES
(1, 'Mehul Makwana', 'ma.makwana36@gmail.com', '', '09033949499', '', '', '', '', '', '0000-00-00', 0, '2023-02-28 00:22:35', '2023-02-28 00:22:35'),
(2, 'Mehul Makwana', 'ma.makwana36@gmail.com', 'Artist, Others', '09033949499', 'Indiana', 'Rajkot', '201-Moon space, Santinagar', '360007', 'Female', '0555-03-17', 0, '2023-02-28 00:30:12', '2023-02-28 00:30:12'),
(3, 'Mehul Makwana', 'ma.makwana36@gmail.com', 'Photographer', '09033949499', 'Indiana', 'Rajkot', '201-Moon space, Santinagar', '360007', 'Other', '1991-04-18', 1, '2023-02-28 00:30:46', '2023-02-28 00:30:46'),
(4, 'Mehul Makwana', 'ma.makwana36@gmail.com', 'Artist', '09033949499', 'Indiana', 'Rajkot', '201-Moon space, Santinagar', '360007', 'Male', '0002-02-01', 1, '2023-03-09 08:15:23', '2023-03-09 08:15:23');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'phone-number', '9769 964 880', NULL, '2023-02-27 09:24:25'),
(2, 'whatsapp-number', '9769 964 880', NULL, '2023-02-28 01:17:22'),
(3, 'email', 'info@rallico.com', NULL, '2023-02-28 01:16:30'),
(4, 'address', 'Road No 4, Thakur Village, Singh Estate, Kandivali  (East), Mumbai , INDIA', NULL, '2024-03-22 17:38:18'),
(5, 'facebook-link', 'https://www.facebook.com/', NULL, '2023-02-27 09:24:25'),
(6, 'instagram-link', 'https://www.instagram.com/', NULL, '2023-02-27 09:24:25'),
(7, 'linkedin-link', 'https://www.linkedin.com/', NULL, '2023-02-27 09:24:25'),
(8, 'youtube-link', 'https://www.youtube.com/', NULL, '2023-02-27 09:24:25'),
(9, 'behance-link', 'https://www.behance.net/', NULL, '2023-02-27 09:24:25');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `name`, `file`, `created_at`, `updated_at`) VALUES
(27, '', '1712304053-1967370529_20230228131325_intro.png', '2024-04-05 15:00:53', '2024-04-05 15:00:53'),
(28, '', '1712304058-1071751688_20230228131606_gif-image.png', '2024-04-05 15:00:58', '2024-04-05 15:00:58'),
(29, '', '1712304064-1256681133_20230228111555_printing-img.png', '2024-04-05 15:01:04', '2024-04-05 15:01:04'),
(30, '', '1712304103-1967370529_20230228131325_intro.png', '2024-04-05 15:01:43', '2024-04-05 15:01:43'),
(31, '', '1712304108-1071751688_20230228131606_gif-image.png', '2024-04-05 15:01:48', '2024-04-05 15:01:48'),
(32, '', '1712304115-1256681133_20230228111555_printing-img.png', '2024-04-05 15:01:55', '2024-04-05 15:01:55');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `created_at`, `updated_at`, `email_verified_at`) VALUES
(1, 'test@test.com', '2023-02-27 11:52:48', '2023-02-27 11:52:48', NULL),
(2, 'ma.makwana36@gmail.com', '2023-02-28 00:03:51', '2023-02-28 00:03:51', NULL),
(3, 'shiva_vani2002@yahoo.com', '2023-02-28 00:51:41', '2023-02-28 00:51:41', NULL),
(4, 'test2@gmail.com', '2023-02-28 00:51:54', '2023-02-28 00:51:54', NULL),
(5, 'ma.makwsana36@gmail.com', '2023-02-28 00:54:26', '2023-02-28 00:54:26', NULL),
(6, 'shiva_vasdasdasdani2002@yahoo.com', '2023-02-28 00:54:48', '2023-02-28 00:54:48', NULL),
(7, 'ma_makwana36@yahoo.com', '2023-02-28 00:55:10', '2023-02-28 00:55:10', NULL),
(8, 'qqthbqddbj.j@monochord.xyz', '2024-03-25 10:07:38', '2024-03-25 10:07:38', NULL),
(9, 'LeoJpv.pjwjbh@wheelry.boats', '2024-03-31 09:31:00', '2024-03-31 09:31:00', NULL),
(10, 'vebaveb269@em2lab.com', '2024-04-26 16:12:03', '2024-04-26 16:12:03', NULL),
(11, 'test@gmail.com', '2024-04-27 00:56:16', '2024-04-27 00:56:16', NULL),
(12, 'test123@gmail.com', '2024-04-27 00:58:03', '2024-04-27 00:58:03', NULL),
(13, 'admin@gmail.com', '2024-04-27 12:21:22', '2024-04-27 12:21:22', NULL),
(16, 'admin456@gmail.com', '2024-04-27 12:54:02', '2024-04-27 12:54:02', NULL),
(17, 'admin114@gmail.com', '2024-04-27 12:55:00', '2024-04-27 12:55:00', NULL),
(18, 'admin645@gmail.com', '2024-04-27 16:29:17', '2024-04-27 16:29:17', NULL),
(19, 'admin78512@gmail.com', '2024-04-27 18:53:14', '2024-04-27 18:53:14', NULL),
(20, 'tarun8613@gmail.com', '2024-04-28 14:52:19', '2024-04-28 14:52:19', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Account', 'test@test.com', NULL, '$2y$10$IMmLQDxNMR/4JkVHhBzaQ.Fy3fhem1//v6gYnJ64FP02ug8OA1g56', NULL, '2023-02-27 06:09:14', '2024-03-22 17:54:42'),
(2, 'Admin Account', 'viral@huub.app', NULL, '$2y$10$/bc3aaFo7yNbivTUuiCz8eiG2/JNu3YB/llmeQwEXh1/miXd/CzJ2', NULL, '2023-02-27 06:09:14', '2024-03-22 17:54:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `experiences`
--
ALTER TABLE `experiences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `files_data`
--
ALTER TABLE `files_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `infodesks`
--
ALTER TABLE `infodesks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `memory-wall`
--
ALTER TABLE `memory-wall`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `prices`
--
ALTER TABLE `prices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pro_member_regs`
--
ALTER TABLE `pro_member_regs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscribers_email_unique` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `experiences`
--
ALTER TABLE `experiences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `files_data`
--
ALTER TABLE `files_data`
  MODIFY `id` bigint(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `infodesks`
--
ALTER TABLE `infodesks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `memory-wall`
--
ALTER TABLE `memory-wall`
  MODIFY `id` bigint(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `prices`
--
ALTER TABLE `prices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `pro_member_regs`
--
ALTER TABLE `pro_member_regs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
