// Array of event objects
var events = [
    {
        name: "Startup Investment Summit 2025",
        date: "25 November 2025",
        location: "Grand Convention Center, Mumbai",
        description: "Join leading investors and innovative startups for networking and pitch presentations"
    },
    {
        name: "Tech Business Investment Forum",
        date: "05 December 2025",
        location: "InvestHub Office, Mumbai",
        description: "Explore investment opportunities in technology-driven businesses"
    },
    {
        name: "Investment Strategy Workshop",
        date: "15 December 2025",
        location: "Online Webinar",
        description: "Learn effective investment strategies from industry experts"
    },
    {
        name: "New Year Business Networking Event",
        date: "10 January 2026",
        location: "Business Club, Mumbai",
        description: "Start the new year by expanding your network with investors and entrepreneurs"
    },
    {
        name: "SME Investment Opportunities Expo",
        date: "22 January 2026",
        location: "Exhibition Hall, Pune",
        description: "Discover investment opportunities in small and medium enterprises"
    },
    {
        name: "Women Entrepreneurs Investment Meet",
        date: "08 February 2026",
        location: "InvestHub Office, Mumbai",
        description: "Celebrating and supporting women-led businesses"
    },
    {
        name: "Real Estate Investment Conference",
        date: "15 February 2026",
        location: "Hotel Grand, Delhi",
        description: "Explore real estate investment opportunities across India"
    },
    {
        name: "Green Energy Investment Summit",
        date: "28 February 2026",
        location: "Convention Center, Bangalore",
        description: "Invest in sustainable and renewable energy projects"
    },
    {
        name: "Healthcare Startup Pitching Event",
        date: "10 March 2026",
        location: "Medical College Auditorium, Chennai",
        description: "Healthcare startups pitch their innovative solutions to investors"
    },
    {
        name: "E-commerce Business Growth Forum",
        date: "20 March 2026",
        location: "Tech Park, Hyderabad",
        description: "Learn about scaling e-commerce businesses with strategic investments"
    }
];

window.onload = function() {
    displayEvents(events);
};

function displayEvents(eventArray) {
    var eventList = document.getElementById("eventList");
    var noResults = document.getElementById("noResults");
    
    eventList.innerHTML = "";
    
    var arrayIsEmpty = (eventArray.length == 0);
    
    if (arrayIsEmpty) {
        noResults.style.display = "block";
        return;
    } else {
        noResults.style.display = "none";
    }
    
    var i = 0;
    while (i < eventArray.length) {
        var currentEvent = eventArray[i];
        
        var eventDiv = document.createElement("div");
        eventDiv.className = "event-item";
        
        var eventName = currentEvent.name;
        var eventDate = currentEvent.date;
        var eventLocation = currentEvent.location;
        var eventDescription = currentEvent.description;
        
        var eventHTML = "<h4>" + eventName + "</h4>" +
                        "<p><strong>Date:</strong> " + eventDate + "</p>" +
                        "<p><strong>Location:</strong> " + eventLocation + "</p>" +
                        "<p>" + eventDescription + "</p>";
        
        eventDiv.innerHTML = eventHTML;
        eventList.appendChild(eventDiv);
        
        i++;
    }
}

function searchEvents() {
    var searchInput = document.getElementById("searchInput").value;
    var keyword = searchInput.toLowerCase();
    
    var filteredEvents = [];
    
    var i = 0;
    while (i < events.length) {
        var currentEvent = events[i];
        
        var eventName = currentEvent.name.toLowerCase();
        var eventLocation = currentEvent.location.toLowerCase();
        var eventDescription = currentEvent.description.toLowerCase();
        
        var nameMatches = (eventName.indexOf(keyword) != -1);
        var locationMatches = (eventLocation.indexOf(keyword) != -1);
        var descriptionMatches = (eventDescription.indexOf(keyword) != -1);
        
        var eventMatches = (nameMatches || locationMatches || descriptionMatches);
        
        if (eventMatches) {
            filteredEvents.push(currentEvent);
        }
        
        i++;
    }
    
    displayEvents(filteredEvents);
}
