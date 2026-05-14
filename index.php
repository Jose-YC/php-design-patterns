<?php
require_once __DIR__ . '/vendor/autoload.php';

// Example usage of the Single Responsibility Principle (SRP) in a simple user management system

// use App\solid\srp\User;
// use App\solid\srp\UserRepository;
// use App\solid\srp\EmailService;  

// $user = new User('John Doe', 'john.doe@example.com');

// $userRepository = new UserRepository();
// $userRepository->save($user);

// $emailService = new EmailService();
// $emailService->sendEmail($user->getEmail(), "Hello, {$user->getName()}!");


// Example usage of the Open/Closed Principle (OCP) in a payment processing system

// use App\solid\ocp\payment\Card;
// use App\solid\ocp\payment\PayPal;
// use App\solid\ocp\ProcessPayment;

// $processPayment = new ProcessPayment();

// $processPayment->process(new Card(), 100.00);
// $processPayment->process(new PayPal(), 111.00);


// Example usage invertion dependencis principle (DIP) in a notification system

// use App\solid\dip\NotificationService;
// use App\solid\dip\EmailService;
// use App\solid\dip\SmsService;
// use App\solid\dip\User;

// $user = new User('John Doe', 'john.doe@example.com', '123-456-7890');

// $emailService = new EmailService();
// $notificationService = new NotificationService($emailService);
// $notificationService->send($user, "Hello, {$user->getName()}!");


// $smsService = new SmsService();
// $notificationService = new NotificationService($smsService);
// $notificationService->send($user, "Hello, {$user->getName()}!");


// Example pattern singleton

// use App\patterns\creational\singleton\ConectioDB;

// $db1 = ConectioDB::getInstance();
// $db1->query("SELECT * FROM users");

// $db2 = ConectioDB::getInstance();
// $db2->query("SELECT * FROM categories");

// Example pattern prototype

// use App\patterns\creational\prototype\User;

// $user1 = new User('John Doe', 'john.doe@example.com');

// $user2 = $user1->clone();
// $user2->setName('Juan Pérez');
// $user2->setEmail('juan.perez@example.com');

// echo "User 1: Name: {$user1->getName()}, Email: {$user1->getEmail()}\n";
// echo "User 2: Name: {$user2->getName()}, Email: {$user2->getEmail()}\n";

// Example pattern factory method

// use App\patterns\creational\factory\NotificationFactory;

// $emailNotification = NotificationFactory::create('email');
// $emailNotification->send("Hello via Email!");

// $smsNotification = NotificationFactory::create('sms');
// $smsNotification->send("Hello via SMS!");

// Example pattern abstract factory

// use App\patterns\creational\abstractFactory\factories\MercadoPagoFactory;

// $mercadoPagoFactory = new MercadoPagoFactory(); // Puedes cambiar a otro proveedor de pago simplemente instanciando una fábrica diferente
// $paymentAuthenticate = $mercadoPagoFactory->createPaymentAuthenticate();
// $paymentProcessor = $mercadoPagoFactory->createPaymentProcessor();
// $paymentValidater = $mercadoPagoFactory->createPaymentValidater();

// $paymentAuthenticate->authenticate();
// $paymentProcessor->initiatePayment(100.00);
// $paymentValidater->validatePayment("transaction123");

// Example pattern builder

// use App\patterns\creational\builder\UserBuilder;

// $user1 = (new UserBuilder())
//     ->setName('John Doe')
//     ->setEmail('john.doe@example.com')
//     ->setPhone('123-456-7890')
//     ->setAddress('123 Main St')
//     ->setPassword('password123')
//     ->build();

// echo "User: Name: {$user1->getName()}, Email: {$user1->getEmail()}, Phone: {$user1->getPhone()}, Address: {$user1->getAddress()}\n";


// Example pattern adapter

// use App\patterns\structural\adapter\factori\NotificateFactori;

// $emailNotification = NotificateFactori::create('email');
// $emailNotification->send("Hello via Email!");

// $smsNotification = NotificateFactori::create('sms');
// $smsNotification->send("Hello via SMS!");


// Example pattern facade

// use App\patterns\structural\facade\MailerFacade;

// $smpConection = new MailerFacade();
// $smpConection->send("username", "password", "Hello, this is a test email!");


// Example pattern Decorator

// use App\patterns\structural\decorator\solution\DrinklSimple;
// use App\patterns\structural\decorator\solution\DrinkLeche;

// $drink = new DrinklSimple();
// $drink->getDescription();
// echo "Costo: " . $drink->getCost() . "\n";

// $drinkLeche = new DrinkLeche($drink);
// $drinkLeche->getDescription();
// echo "Costo: " . $drinkLeche->getCost() . "\n";