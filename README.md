# Take-Home Exercise — Frontend Developer

## What We're Looking For

- Strong frontend fundamentals — HTML, CSS, JS/TS
- An eye for design and the ability to interpret and implement UI direction
- Comfort working in a PHP environment, specifically Laravel & Livewire

## Before You Start

**⏱ Expected time: ~1 hour.** Feel free to time yourself — we want to respect everyone's time and won't favor candidates who blatantly went past the hour.

**🤖 A note on AI:** We highly recommend avoiding AI for this exercise. At ArborXR we use AI extensively, but we need to evaluate *your* skills — we already know what Claude can do ;) We'll ask you about your code during the interview, so it's best if you own every line.

*TL;DR: Use AI at your own risk. If we feel you've been vibe-coding without critical thinking, it will impact our assessment. Less is more — we'd rather see less human code than AI slop.*

**🎨 Show us who you are.** This exercise is intentionally "vanilla" so you can show us your personality. Want to add a slick interaction, animation, or custom component? Go for it. There are no right or wrong answers — just be yourself and have fun.
NB: During the interview, we'll ask you to tackle three small tickets live while sharing your screen. Nothing scary — just a chance to see how you work in real time.


## Local Development Setup

The app is fully Dockerized — no need to install PHP, Node, or Composer on your machine. You just need a Docker runtime.
**Mac / Linux:** We recommend [OrbStack](https://orbstack.dev/) — it's a single install and significantly faster than Docker Desktop. Make sure the Docker context is set to OrbStack (see [side-by-side setup](https://docs.orbstack.dev/install#docker-context)).
**Windows:** [Docker Desktop](https://www.docker.com/products/docker-desktop/) works fine.
Once Docker is running:

```
docker compose up
```

That's it. The app will be available at `http://localhost` and Vite will hot-reload on file changes.

> If you need to run artisan commands: `docker compose exec app php artisan <command>`


---------


## The Sample App

This is a Laravel 12 app built with **Livewire 4**, **Tailwind CSS 4**, and **[Flux](https://fluxui.dev)** (Livewire's official UI component library). Alpine.js is included via Livewire.

![Sample App Screenshot](public/imgs/sample_app.png)

It comes pre-configured with:

- ArborXR branding and a simple app layout (sidebar navigation, top bar)
- A **Devices** index page displaying a table of VR devices (powered by [Sushi](https://github.com/calebporzio/sushi) — no database setup needed)
- A search bar to filter devices
- Row selection (checkboxes) on the devices table
- A mock AI Agent service (`App\Services\MockAgentService`) that returns structured responses — no real AI integration needed

> **Tip:** Flux provides ready-made components like `<flux:button>`, `<flux:input>`, `<flux:modal>`, etc. Feel free to use them — check the [Flux docs](https://fluxui.dev/docs) for the full list.

The mock agent returns messages in this shape:

```json
{
  "id": "msg_123",
  "content": "I'll deploy 3 apps to the selected devices. Should I reboot after?",
  "timestamp": "2024-01-01 12:00:00",
  "actions": [
    { "label": "Yes, reboot after", "value": "confirm_reboot" },
    { "label": "No, just deploy", "value": "deploy_only" },
    { "label": "Cancel", "value": "cancel" }
  ]
}
```

> **Note:** The `actions` array is **optional** — not every response will include it. When present, it contains buttons the agent is prompting the user with. Your UI should handle both cases: plain text responses and responses with action buttons.

---------

## Your Task

### AXR-1001: Implement AI Agent Chat Drawer

**Title:** Add a chat drawer that lets users interact with an AI agent for selected devices

**Description:**
Users should be able to select one or more devices from the table and open a chat drawer to interact with the AI agent. The agent helps users perform bulk actions using natural language (e.g. *"Deploy these 3 apps and reboot when done"*).

**Acceptance Criteria:**

- [X] Selecting devices in the table enables an "Ask Agent" button (or similar entry point)
- [X] Clicking the button opens a slide-over / drawer panel
- [X] The drawer displays which devices are selected
- [X] Users can type a message and send it to the mock agent service
- [X] Agent responses are displayed in a chat-style conversation thread
- [ ] When an agent response includes `actions`, render them as clickable buttons in the conversation
- [ ] Clicking an action button sends its label back as a new user message
- [X] The drawer can be closed and reopened without losing conversation state

**Notes:** Focus on the UI/UX — layout, interaction feel, and polish. The mock service handles the "backend" for you.

🚀 Got time left? Feel free to go beyond the brief — add a feature, improve the UX, surprise us. We love seeing creativity and initiative.
