# Inventory Tracker - Frontend

This is the Vue 3 application for the Inventory Tracker project. It communicates with the Laravel API to manage and visualize product stock updates.

## 🚀 Getting Started

Ensure you have the backend API running first.

### 1. Installation

Install the necessary dependencies using npm:

```bash
npm install
```

### 2. Environment Configuration

Copy the example environment file and update it with your backend API URL:

```bash
cp .env.example .env
```

### 3. Development

Start the development server with Hot Module Replacement (HMR):

```bash
npm run dev
```

The application will typically be accessible at [http://localhost:5173](http://localhost:5173).

### 3. Build for Production

To create a production-ready bundle:

```bash
npm run build
```

The output will be generated in the `dist` directory.

## 🛠 Tech Stack

- **Framework**: Vue 3 (Composition API)
- **Build Tool**: Vite
- **Language**: TypeScript
- **Styling**: Tailwind CSS v4
- **State Management**: Vue Composables
- **API Client**: Axios

## 📂 Project Structure

- `src/components/`: Reusable UI components.
- `src/services/`: API integration and services.
- `src/composables/`: Shared reactive logic (e.g., `useProducts`).
- `src/views/`: Main page components.
- `src/assets/`: Static assets and global styles.

---

Built with 💙 and ⚡ for high-performance inventory tracking.
