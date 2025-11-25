<?php

namespace App\DataFixtures;

use App\Entity\Attendee;
use App\Entity\Category;
use App\Entity\Event;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create Categories
        $categories = $this->createCategories($manager);

        // Create Users (Event Organizers)
        $users = $this->createUsers($manager);

        // Create Events
        $events = $this->createEvents($manager, $categories, $users);

        // Create Attendees
        $this->createAttendees($manager, $events);

        $manager->flush();
    }

    private function createCategories(ObjectManager $manager): array
    {
        $categoriesData = [
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Tech conferences, workshops, and meetups'],
            ['name' => 'Business', 'slug' => 'business', 'description' => 'Business networking and professional development'],
            ['name' => 'Arts & Culture', 'slug' => 'arts-culture', 'description' => 'Cultural events, exhibitions, and performances'],
            ['name' => 'Sports & Fitness', 'slug' => 'sports-fitness', 'description' => 'Sports events, fitness classes, and competitions'],
            ['name' => 'Education', 'slug' => 'education', 'description' => 'Educational workshops, seminars, and training'],
            ['name' => 'Music & Entertainment', 'slug' => 'music-entertainment', 'description' => 'Concerts, shows, and entertainment events'],
        ];

        $categories = [];
        foreach ($categoriesData as $data) {
            $category = new Category();
            $category->setName($data['name']);
            $category->setSlug($data['slug']);
            $category->setDescription($data['description']);
            $manager->persist($category);
            $categories[] = $category;
        }

        return $categories;
    }

    private function createUsers(ObjectManager $manager): array
    {
        $usersData = [
            [
                'email' => 'admin@admin.com',
                'firstName' => 'Admin',
                'lastName' => 'User',
                'phone' => '555-0100',
                'organization' => 'Event Management System',
                'roles' => ['ROLE_USER', 'ROLE_ADMIN'],
                'password' => 'Password@123'
            ],
            [
                'email' => 'john.doe@example.com',
                'firstName' => 'John',
                'lastName' => 'Doe',
                'phone' => '555-0101',
                'organization' => 'Tech Events Inc.',
                'roles' => ['ROLE_USER', 'ROLE_ORGANIZER'],
                'password' => 'password123'
            ],
            [
                'email' => 'sarah.smith@example.com',
                'firstName' => 'Sarah',
                'lastName' => 'Smith',
                'phone' => '555-0102',
                'organization' => 'Business Solutions Ltd.',
                'roles' => ['ROLE_USER', 'ROLE_ORGANIZER'],
                'password' => 'password123'
            ],
            [
                'email' => 'michael.brown@example.com',
                'firstName' => 'Michael',
                'lastName' => 'Brown',
                'phone' => '555-0103',
                'organization' => 'Cultural Events Co.',
                'roles' => ['ROLE_USER', 'ROLE_ORGANIZER'],
                'password' => 'password123'
            ],
            [
                'email' => 'emma.wilson@example.com',
                'firstName' => 'Emma',
                'lastName' => 'Wilson',
                'phone' => '555-0104',
                'organization' => 'Sports Management Group',
                'roles' => ['ROLE_USER', 'ROLE_ORGANIZER'],
                'password' => 'password123'
            ],
        ];

        $users = [];
        foreach ($usersData as $data) {
            $user = new User();
            $user->setEmail($data['email']);
            $user->setFirstName($data['firstName']);
            $user->setLastName($data['lastName']);
            $user->setPhone($data['phone']);
            $user->setOrganization($data['organization']);
            $user->setRoles($data['roles']);
            $user->setPassword($this->passwordHasher->hashPassword($user, $data['password']));
            $manager->persist($user);
            $users[] = $user;
        }

        return $users;
    }

    private function createEvents(ObjectManager $manager, array $categories, array $users): array
    {
        $eventsData = [
            [
                'title' => 'Web Development Summit 2025',
                'description' => 'Join us for a comprehensive web development conference featuring the latest trends in frontend and backend technologies. Learn from industry experts and network with fellow developers.',
                'location' => 'San Francisco Convention Center, CA',
                'startDate' => new \DateTime('+30 days 09:00'),
                'endDate' => new \DateTime('+30 days 18:00'),
                'maxAttendees' => 500,
                'price' => '299.00',
                'status' => 'published',
                'imageUrl' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800',
                'category' => 0,
                'organizer' => 0,
            ],
            [
                'title' => 'AI & Machine Learning Workshop',
                'description' => 'Hands-on workshop covering practical applications of AI and machine learning. Perfect for beginners and intermediate learners. Includes real-world project examples.',
                'location' => 'Tech Hub, New York, NY',
                'startDate' => new \DateTime('+15 days 10:00'),
                'endDate' => new \DateTime('+15 days 16:00'),
                'maxAttendees' => 100,
                'price' => '199.00',
                'status' => 'published',
                'imageUrl' => 'https://images.unsplash.com/photo-1555255707-c07966088b7b?w=800',
                'category' => 0,
                'organizer' => 0,
            ],
            [
                'title' => 'Startup Networking Mixer',
                'description' => 'Connect with fellow entrepreneurs, investors, and startup enthusiasts. Great opportunity to pitch your ideas and find potential co-founders or investors.',
                'location' => 'Innovation Hub, Austin, TX',
                'startDate' => new \DateTime('+7 days 18:00'),
                'endDate' => new \DateTime('+7 days 21:00'),
                'maxAttendees' => 150,
                'price' => null,
                'status' => 'published',
                'imageUrl' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=800',
                'category' => 1,
                'organizer' => 1,
            ],
            [
                'title' => 'Digital Marketing Strategies 2025',
                'description' => 'Learn the latest digital marketing strategies including SEO, social media marketing, content marketing, and email campaigns. Suitable for marketing professionals and business owners.',
                'location' => 'Business Center, Chicago, IL',
                'startDate' => new \DateTime('+20 days 09:00'),
                'endDate' => new \DateTime('+20 days 17:00'),
                'maxAttendees' => 200,
                'price' => '149.00',
                'status' => 'published',
                'imageUrl' => 'https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?w=800',
                'category' => 1,
                'organizer' => 1,
            ],
            [
                'title' => 'Contemporary Art Exhibition',
                'description' => 'Explore works from emerging and established contemporary artists. The exhibition features paintings, sculptures, and digital art installations.',
                'location' => 'Metropolitan Art Gallery, Boston, MA',
                'startDate' => new \DateTime('+5 days 10:00'),
                'endDate' => new \DateTime('+5 days 20:00'),
                'maxAttendees' => 300,
                'price' => '25.00',
                'status' => 'published',
                'imageUrl' => 'https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=800',
                'category' => 2,
                'organizer' => 2,
            ],
            [
                'title' => 'Jazz Music Festival',
                'description' => 'Enjoy an evening of live jazz music featuring renowned local and international artists. Food and beverages available for purchase.',
                'location' => 'Harbor Park Amphitheater, Seattle, WA',
                'startDate' => new \DateTime('+45 days 17:00'),
                'endDate' => new \DateTime('+45 days 23:00'),
                'maxAttendees' => 1000,
                'price' => '75.00',
                'status' => 'published',
                'imageUrl' => 'https://images.unsplash.com/photo-1511192336575-5a79af67a629?w=800',
                'category' => 5,
                'organizer' => 2,
            ],
            [
                'title' => 'Marathon Training Camp',
                'description' => 'Intensive 3-day training camp for marathon runners. Includes coaching sessions, nutrition workshops, and practice runs. All skill levels welcome.',
                'location' => 'Riverside Sports Complex, Portland, OR',
                'startDate' => new \DateTime('+10 days 06:00'),
                'endDate' => new \DateTime('+12 days 18:00'),
                'maxAttendees' => 80,
                'price' => '350.00',
                'status' => 'published',
                'imageUrl' => 'https://images.unsplash.com/photo-1452626038306-9aae5e071dd3?w=800',
                'category' => 3,
                'organizer' => 3,
            ],
            [
                'title' => 'Yoga & Meditation Retreat',
                'description' => 'Weekend wellness retreat focusing on yoga, meditation, and mindfulness practices. Includes healthy meals and accommodation.',
                'location' => 'Mountain View Retreat Center, Denver, CO',
                'startDate' => new \DateTime('+25 days 14:00'),
                'endDate' => new \DateTime('+27 days 12:00'),
                'maxAttendees' => 50,
                'price' => '499.00',
                'status' => 'published',
                'imageUrl' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=800',
                'category' => 3,
                'organizer' => 3,
            ],
            [
                'title' => 'Python Programming Bootcamp',
                'description' => 'Intensive 5-day Python programming bootcamp covering fundamentals to advanced topics. Hands-on projects and career guidance included.',
                'location' => 'Tech Academy, Miami, FL',
                'startDate' => new \DateTime('+40 days 09:00'),
                'endDate' => new \DateTime('+44 days 17:00'),
                'maxAttendees' => 60,
                'price' => '899.00',
                'status' => 'published',
                'imageUrl' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=800',
                'category' => 4,
                'organizer' => 0,
            ],
            [
                'title' => 'Public Speaking Masterclass',
                'description' => 'Overcome your fear of public speaking and learn techniques to deliver powerful presentations. Includes video feedback and practice sessions.',
                'location' => 'Learning Center, Philadelphia, PA',
                'startDate' => new \DateTime('+18 days 10:00'),
                'endDate' => new \DateTime('+18 days 16:00'),
                'maxAttendees' => 40,
                'price' => '129.00',
                'status' => 'published',
                'imageUrl' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=800',
                'category' => 4,
                'organizer' => 1,
            ],
        ];

        $events = [];
        foreach ($eventsData as $data) {
            $event = new Event();
            $event->setTitle($data['title']);
            $event->setDescription($data['description']);
            $event->setLocation($data['location']);
            $event->setStartDate($data['startDate']);
            $event->setEndDate($data['endDate']);
            $event->setMaxAttendees($data['maxAttendees']);
            $event->setPrice($data['price']);
            $event->setStatus($data['status']);
            $event->setImageUrl($data['imageUrl']);
            $event->setCategory($categories[$data['category']]);
            $event->setOrganizer($users[$data['organizer']]);
            $manager->persist($event);
            $events[] = $event;
        }

        return $events;
    }

    private function createAttendees(ObjectManager $manager, array $events): void
    {
        $attendeesData = [
            ['firstName' => 'Alice', 'lastName' => 'Johnson', 'email' => 'alice.j@email.com', 'phone' => '555-1001'],
            ['firstName' => 'Bob', 'lastName' => 'Martinez', 'email' => 'bob.m@email.com', 'phone' => '555-1002'],
            ['firstName' => 'Carol', 'lastName' => 'Davis', 'email' => 'carol.d@email.com', 'phone' => '555-1003'],
            ['firstName' => 'David', 'lastName' => 'Garcia', 'email' => 'david.g@email.com', 'phone' => '555-1004'],
            ['firstName' => 'Eve', 'lastName' => 'Rodriguez', 'email' => 'eve.r@email.com', 'phone' => '555-1005'],
            ['firstName' => 'Frank', 'lastName' => 'Wilson', 'email' => 'frank.w@email.com', 'phone' => '555-1006'],
            ['firstName' => 'Grace', 'lastName' => 'Lee', 'email' => 'grace.l@email.com', 'phone' => '555-1007'],
            ['firstName' => 'Henry', 'lastName' => 'Taylor', 'email' => 'henry.t@email.com', 'phone' => '555-1008'],
            ['firstName' => 'Iris', 'lastName' => 'Anderson', 'email' => 'iris.a@email.com', 'phone' => '555-1009'],
            ['firstName' => 'Jack', 'lastName' => 'Thomas', 'email' => 'jack.t@email.com', 'phone' => '555-1010'],
            ['firstName' => 'Kate', 'lastName' => 'Jackson', 'email' => 'kate.j@email.com', 'phone' => '555-1011'],
            ['firstName' => 'Liam', 'lastName' => 'White', 'email' => 'liam.w@email.com', 'phone' => '555-1012'],
            ['firstName' => 'Mia', 'lastName' => 'Harris', 'email' => 'mia.h@email.com', 'phone' => '555-1013'],
            ['firstName' => 'Noah', 'lastName' => 'Martin', 'email' => 'noah.m@email.com', 'phone' => '555-1014'],
            ['firstName' => 'Olivia', 'lastName' => 'Thompson', 'email' => 'olivia.t@email.com', 'phone' => '555-1015'],
        ];

        $statuses = ['registered', 'confirmed', 'registered'];
        $specialReqs = [
            null,
            'Vegetarian meal',
            'Wheelchair accessible seating',
            'No dietary restrictions',
            null,
        ];

        // Add multiple attendees to each event
        foreach ($events as $index => $event) {
            $attendeeCount = rand(5, 15); // Random number of attendees per event
            for ($i = 0; $i < $attendeeCount && $i < count($attendeesData); $i++) {
                $data = $attendeesData[($index * 3 + $i) % count($attendeesData)];
                $attendee = new Attendee();
                $attendee->setFirstName($data['firstName']);
                $attendee->setLastName($data['lastName']);
                $attendee->setEmail($data['email']);
                $attendee->setPhone($data['phone']);
                $attendee->setEvent($event);
                $attendee->setStatus($statuses[array_rand($statuses)]);
                $attendee->setSpecialRequirements($specialReqs[array_rand($specialReqs)]);
                $attendee->setRegistrationDate(new \DateTime('-' . rand(1, 30) . ' days'));
                $manager->persist($attendee);
            }
        }
    }
}
