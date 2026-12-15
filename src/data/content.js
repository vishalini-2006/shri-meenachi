export const brand = {
  name: 'Shri Kamachi',
  tagline: 'Two services. One family name you can trust.',
  phoneCatering: '+91 98765 43210',
  phoneTaxi: '+91 98765 43211',
  email: 'hello@shrikamachi.in',
  address: 'No. 24, Big Bazaar Street, Madurai, Tamil Nadu - 625001',
  hours: 'Catering desk: 8:00 AM – 9:00 PM · Taxi line: 24/7',
  since: 1998,
  bank: {
    name: 'Shri Kamachi',
    bankName: 'State Bank of India',
    accountName: 'SHRI KAMACHI CATERING & TAXI SERVICES',
    accountNumber: '0000000000000000',
    ifsc: 'SBIN0000000',
    upi: 'shrikamachi@upi',
  },
}

export const menuCategories = [
  {
    id: 'breakfast',
    title: 'Morning Tiffin',
    blurb: 'Idli, dosai, pongal and chutneys, served hot on wood-fired counters.',
    src: '/images/menu/breakfast.jpg',
    items: [
      { name: 'Sambar Idli & Podi Idli', note: 'Steamed rice cakes, two ways' },
      { name: 'Ghee Roast Dosai', note: 'Crisp-edged, served with 3 chutneys' },
      { name: 'Ven Pongal', note: 'Moong dal & rice, cracked pepper, cashew' },
      { name: 'Medu Vadai', note: 'Urad dal fritters, sambar on the side' },
    ],
  },
  {
    id: 'lunch',
    title: 'Kalyana Sappadu (Wedding Lunch)',
    blurb: 'Full banana-leaf spread — the centrepiece of every Shri Kamachi wedding order.',
    src: '/images/menu/lunch.jpg',
    items: [
      { name: 'Steamed Rice & Ghee', note: 'Ponni rice, cow ghee' },
      { name: 'Sambar, Rasam & Kootu', note: 'Three-course wet sides' },
      { name: 'Kalyana Poriyal Trio', note: 'Beans, cabbage & carrot' },
      { name: 'Payasam Counter', note: 'Semiya, paruppu, and paal payasam' },
    ],
  },
  {
    id: 'counters',
    title: 'Live Counters',
    blurb: 'Chaat, rotis and desserts, cooked to order in front of your guests.',
    src: '/images/menu/counters.jpg',
    items: [
      { name: 'Rumali Roti & Kurma', note: 'Hand-tossed, cooked live' },
      { name: 'Chaat Corner', note: 'Pani puri, bhel, sundal' },
      { name: 'Live Jalebi & Halwa', note: 'Fried fresh, served warm' },
      { name: 'Ice Cream Counter', note: '4 flavours, unlimited scoops' },
    ],
  },
  {
    id: 'bags',
    title: 'Thamboolam & Return Gifts',
    blurb: 'Packed take-home bags — betel leaves, fruit, and a sweet, arranged neatly.',
    src: '/images/menu/bags.jpg',
    items: [
      { name: 'Thamboolam Bag', note: 'Betel leaf, areca nut, banana, coconut' },
      { name: 'Sweet Box', note: 'Mysore pak or badusha, boxed' },
      { name: 'Custom Return Gift', note: 'Branded packing on request' },
    ],
  },
]

export const cateringOccasions = [
  'Wedding', 'Engagement', 'Seemantham', 'Naming Ceremony', 'Birthday',
  'House Warming', 'Mehndi', 'Corporate Event', 'Retirement', 'Anniversary',
]

export const heroSlides = [
  {
    id: 1,
    image: '/images/slider/slide-1.jpg',
    kicker: 'Event Catering',
    title: 'Feed 50 guests\nor 1,500.',
    text: 'Banana-leaf weddings, live counters and thamboolam bags — planned, cooked and served by one team that has run Madurai kitchens since 1998.',
    cta: { label: 'View the menu', to: '/menu', tone: '' },
  },
  {
    id: 2,
    image: '/images/slider/slide-2.jpg',
    kicker: 'Call Taxi',
    title: 'Get a car,\nday or 3 AM.',
    text: 'A verified fleet on call around the clock — airport runs, outstation trips and wedding-guest transport, fare quoted before you book.',
    cta: { label: 'Book a taxi', to: '/contact', tone: 'taxi' },
  },
  {
    id: 3,
    image: '/images/slider/slide-3.jpg',
    kicker: 'One family, two services',
    title: 'Kitchen by day.\nFleet by night.',
    text: 'The same trusted Shri Kamachi family behind your wedding lunch and your midnight airport pickup — booked in one call.',
    cta: { label: 'Get in touch', to: '/contact', tone: '' },
  },
]

export const taxiFleet = [
  { id: 'hatch', name: 'City Hatchback', seats: 4, use: 'Quick airport runs & solo city trips', fare: '₹13/km' },
  { id: 'sedan', name: 'Premium Sedan', seats: 4, use: 'Business travel & outstation comfort', fare: '₹17/km' },
  { id: 'suv', name: 'Family SUV', seats: 6, use: 'Group travel, wedding guest pickups', fare: '₹22/km' },
  { id: 'tempo', name: 'Tempo Traveller', seats: 12, use: 'Large groups paired with catering events', fare: '₹32/km' },
]

export const taxiRoutes = [
  'Airport Transfer', 'Railway Pickup', 'Outstation', 'Wedding Fleet',
  'Hourly Rental', 'Corporate Pickup', 'Night Drop', 'Temple Tour',
]

export const services = [
  {
    id: 'catering',
    kind: 'catering',
    title: 'Event Catering',
    summary: 'From a 50-guest naming ceremony to an 1,800-plate wedding, one kitchen team plans, cooks and serves on-site.',
    points: ['Traditional banana-leaf service', 'Live counters & dessert stations', 'Dedicated event captain on the day'],
  },
  {
    id: 'taxi',
    kind: 'taxi',
    title: 'Call Taxi Service',
    summary: 'A vetted fleet on call around the clock — the same reliability our catering clients already trust, now on the road.',
    points: ['24/7 dispatch line', 'Verified, uniformed drivers', 'Fixed fare quoted before you book'],
  },
]

export const testimonials = [
  {
    quote: 'We ordered breakfast and lunch for 300 guests. Both were served hot, on time, without a single reminder from our side.',
    name: 'Prem Kumar K.',
    context: 'Wedding, 300 guests · Madurai',
  },
  {
    quote: 'Booked their tempo traveller to move our wedding guests from the station to the hall. Driver was early, van was spotless.',
    name: 'Divya Shankar',
    context: 'Wedding fleet · 3 days',
  },
  {
    quote: 'Called for a night airport drop with two hours notice. Car arrived in fifteen minutes, fare matched what was quoted.',
    name: 'Arun Balaji',
    context: 'Night airport drop',
  },
]

export const stats = [
  { value: '26+', label: 'Years serving Madurai families' },
  { value: '4,200+', label: 'Events catered' },
  { value: '38', label: 'Vehicles on call' },
  { value: '24/7', label: 'Taxi dispatch line' },
]

export const galleryImages = [
  { id: 1, tag: 'catering', title: 'Banana-leaf wedding lunch', src: '/images/gallery/1.jpg' },
  { id: 2, tag: 'catering', title: 'Live jalebi counter', src: '/images/gallery/2.jpg' },
  { id: 3, tag: 'catering', title: 'Banana-leaf spread, full table', src: '/images/gallery/3.jpg' },
  { id: 4, tag: 'catering', title: 'Thamboolam packing table', src: '/images/gallery/4.jpg' },
  { id: 5, tag: 'catering', title: 'Morning tiffin spread', src: '/images/gallery/5.jpg' },
  { id: 6, tag: 'catering', title: 'Serving line at an event', src: '/images/gallery/6.jpg' },
  { id: 7, tag: 'catering', title: 'Chaat live counter', src: '/images/gallery/7.jpg' },
  { id: 8, tag: 'catering', title: 'Payasam & dessert station', src: '/images/gallery/8.jpg' },
  { id: 9, tag: 'catering', title: 'Kalyana sappadu, close-up', src: '/images/gallery/9.jpg' },
  { id: 10, tag: 'taxi', title: 'Sedan fleet, airport bay', src: '/images/taxi/taxi-1.jpg' },
  { id: 11, tag: 'taxi', title: 'Wedding-day tempo traveller', src: '/images/taxi/taxi-2.jpg' },
  { id: 12, tag: 'taxi', title: 'Night city pickup', src: '/images/taxi/taxi-3.jpg' },
]

export const blogPosts = [
  {
    slug: 'plan-wedding-catering-timeline',
    title: 'How far ahead should you book wedding catering in Madurai?',
    excerpt: 'A month-by-month checklist for guest counts, menu tastings and live-counter add-ons.',
    date: 'July 12, 2026',
    category: 'Catering',
    readTime: '5 min read',
    src: '/images/blog/plan-wedding-catering-timeline.jpg',
    body: [
      'Most Shri Kamachi weddings are booked eight to ten weeks out, but the popular December and Aadi-month dates fill faster.',
      'Start with a guest estimate, even a rough one. It decides kitchen headcount, counter selection and hall coordination before anything else is finalised.',
      'Lock the core lunch menu six weeks out, then use the final two weeks for live-counter choices and thamboolam packing details.',
      'Confirm parking and vehicle access for our vans early — this is also when it helps to book taxi pickups for out-of-town guests in the same call.',
    ],
  },
  {
    slug: 'call-taxi-airport-checklist',
    title: 'Booking a night airport drop: what to tell the dispatcher',
    excerpt: 'Five details that get you an accurate fare and an on-time pickup, every time.',
    date: 'June 28, 2026',
    category: 'Call Taxi',
    readTime: '4 min read',
    src: '/images/blog/call-taxi-airport-checklist.jpg',
    body: [
      'Share your exact pickup point, not just the area name — apartment gate references save five minutes at 3 AM.',
      'Give your flight number, not just the time. Our dispatch tracks delays so the driver is never sent out early or late.',
      'Mention luggage count if you are travelling with more than two bags — it decides whether we send a sedan or an SUV.',
      'Ask for the fare before confirming. We quote a fixed number up front so there are no surprises at drop-off.',
    ],
  },
  {
    slug: 'live-counters-worth-it',
    title: 'Are live food counters worth it for a home function?',
    excerpt: 'Chaat, dosai and dessert stations aren’t just for big weddings — here’s when they make sense.',
    date: 'June 9, 2026',
    category: 'Catering',
    readTime: '3 min read',
    src: '/images/blog/live-counters-worth-it.jpg',
    body: [
      'Live counters shine when guests linger — housewarmings, engagement evenings, retirement parties.',
      'For a seated lunch of under 60 guests, one live counter (usually chaat or dessert) is enough; more can crowd a home courtyard.',
      'They need a little more space and a power point nearby — our team surveys the venue before confirming a counter list.',
    ],
  },
  {
    slug: 'wedding-guest-fleet-planning',
    title: 'Coordinating vehicles and catering for the same wedding day',
    excerpt: 'Why families booking both services with us get a single day-of contact instead of two.',
    date: 'May 22, 2026',
    category: 'Call Taxi',
    readTime: '4 min read',
    src: '/images/blog/wedding-guest-fleet-planning.jpg',
    body: [
      'When both services are booked together, one event captain manages the kitchen timeline and the pickup schedule side by side.',
      'This matters most around the muhurtham — guest pickups and food service both need to land inside the same narrow window.',
      'Ask for a combined run-sheet when you book; it lists every vehicle and every counter against the hour.',
    ],
  },
]
