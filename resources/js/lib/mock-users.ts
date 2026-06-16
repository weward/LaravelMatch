export type User = {
    id: string;
    name: string;
    age: number;
    location: string;
    bio: string;
    image: string;
    interests: string[];
};

export const mockUsers: User[] = [
    {
        id: '1',
        name: 'Sofia',
        age: 27,
        location: 'Brooklyn, NY',
        bio: 'Coffee enthusiast, studio painter, and amateur potter. Looking for someone to share interests with.',
        image: 'ttps://images.unsplash.com/photo-1544005313-94ddf0286df2?w=688&auto=format&fit=crop',
        interests: ['Painting', 'Pottery', 'Therapeutic music'],
    },
    {
        id: '2',
        name: 'Liam',
        age: 31,
        location: 'Austin, TX',
        bio: 'Old school',
        image: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=600&h=800&fit=crop',
        interests: ['Architecture', 'Vinyl', 'Travel'],
    },
    {
        id: '3',
        name: 'Mia',
        age: 24,
        location: 'Portland, OR',
        bio: 'Yoga teacher, Plant mom. Starting to love baking. Tea over coffee, always.',
        image: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=688&auto=format&fit=crop',
        interests: ['Yoga', 'Baking', 'Plants'],
    },
    {
        id: '4',
        name: 'Noah',
        age: 29,
        location: 'Chicago, IL',
        bio: 'Software engineer who bikes on weekends. Trying to produce more, scroll less.',
        image: 'https://plus.unsplash.com/premium_photo-1673866484792-c5a36a6c025e?q=80&w=687&auto=format&fit=crop',
        interests: ['Climbing', 'Tech', 'Reading'],
    },
    {
        id: '5',
        name: 'Emma',
        age: 33,
        location: 'San Francisco, CA',
        bio: 'Dog mom to a very demanding malamute.',
        image: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?q=80&w=687&auto=format&fit=crop',
        interests: ['Surfing', 'Design', 'Dogs'],
    },
    {
        id: '6',
        name: 'Ethan',
        age: 26,
        location: 'Denver, CO',
        bio: 'Photographer. Photography',
        image: 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?w=600&h=800&fit=crop',
        interests: ['Biking', 'Cooking', 'Photography'],
    },
    {
        id: '7',
        name: 'Ava',
        age: 28,
        location: 'Seattle, WA',
        bio: 'Good bookshops, waves, gentle breeze and moonlight',
        image: 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?q=80&w=687&auto=format&fit=crop',
        interests: ['Ocean', 'Books', 'Science'],
    },
    {
        id: '8',
        name: 'Lucas',
        age: 35,
        location: 'Miami, FL',
        bio: 'Rockstar chef dad to three amazing kids. Foodie.',
        image: 'https://plus.unsplash.com/premium_photo-1693258698597-1b2b1bf943cc?q=80&w=687&auto=format&fit=crop',
        interests: ['Cooking', 'Travel', 'Wine'],
    },
    {
        id: '9',
        name: 'Isabella',
        age: 22,
        location: 'Los Angeles, CA',
        bio: 'Offbeat. Lover of midnight movies and lame pancakes.',
        image: 'https://images.unsplash.com/photo-1544717305-2782549b5136?q=80&w=687&auto=format&fit=crop',
        interests: ['Film', 'Writing', 'Coffee', 'pancakes'],
    },
    {
        id: '10',
        name: 'Oliver',
        age: 30,
        location: 'Boston, MA',
        bio: 'Med resident. Jazz drummer. Terrible singer.',
        image: 'https://images.unsplash.com/photo-1584999734482-0361aecad844?q=80&w=880&auto=format&fit=crop',
        interests: ['Running', 'Jazz', 'Medicine'],
    },
    {
        id: '11',
        name: 'Chloe',
        age: 26,
        location: 'Nashville, TN',
        bio: 'Dancer. Songwriter. Coffee. Cakes.',
        image: 'https://images.unsplash.com/photo-1541823709867-1b206113eafd?q=80&w=687&auto=format&fit=crop',
        interests: ['Music', 'Songwriting', 'Teaching'],
    },
    {
        id: '12',
        name: 'Henry',
        age: 38,
        location: 'Brooklyn, NY',
        bio: 'Dad of two great kids. Carpenter, rock musician, learner.',
        image: 'https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?w=600&h=800&fit=crop',
        interests: ['Woodworking', 'Drums', 'Family'],
    },
];

export type Message = {
    id: string;
    userId: string;
    preview: string;
    timestamp: string;
    conversation: { from: 'me' | 'them'; text: string; time: string }[];
};

export const mockMessages: Message[] = [
    {
        id: 'm1',
        userId: '1',
        preview: 'Sounds great — Saturday works!',
        timestamp: '2m ago',
        conversation: [
            {
                from: 'them',
                text: 'Hey! I loved your profile, the pottery thing is so cool.',
                time: 'Yesterday 9:14 PM',
            },
            {
                from: 'me',
                text: 'Thank you! Wanna grab coffee this weekend?',
                time: 'Yesterday 9:20 PM',
            },
            {
                from: 'them',
                text: 'Sounds great — Saturday works!',
                time: '2m ago',
            },
        ],
    },
    {
        id: 'm2',
        userId: '3',
        preview: 'I know the best tea spot in town 🍵',
        timestamp: '1h ago',
        conversation: [
            {
                from: 'me',
                text: 'Tea recommendations?',
                time: 'Today 10:00 AM',
            },
            {
                from: 'them',
                text: 'I know the best tea spot in town 🍵',
                time: '1h ago',
            },
        ],
    },
    {
        id: 'm3',
        userId: '7',
        preview: 'Have you been to the new aquarium exhibit?',
        timestamp: '3h ago',
        conversation: [
            {
                from: 'them',
                text: 'Have you been to the new aquarium exhibit?',
                time: '3h ago',
            },
        ],
    },
    {
        id: 'm4',
        userId: '11',
        preview: "I'll send you the playlist later!",
        timestamp: '1d ago',
        conversation: [
            {
                from: 'me',
                text: 'What are you listening to lately?',
                time: 'Yesterday',
            },
            {
                from: 'them',
                text: "I'll send you the playlist later!",
                time: '1d ago',
            },
        ],
    },
];
