# Project Overview: Pharmacy SaaS Platform

## 1. Project Introduction

We are building a SaaS-based platform specifically for retail medical stores and pharmacies in India, initially targeting pharmacy owners in Uttar Pradesh.

The main objective is to help independent pharmacy owners and pharmacy chains establish their digital presence, manage their pharmacy information, maintain important business documents, and create a professional online identity without requiring technical knowledge.

Many small and medium-sized medical stores still operate without a proper website or digital infrastructure. They often depend on offline customers and traditional business practices.

Our platform aims to bridge this gap by providing an affordable, easy-to-use, and scalable digital solution.

This is not intended to be a traditional pharmacy billing or inventory ERP in its initial version. The primary focus is pharmacy registration, digital presence, website management, compliance-related information, and AI-powered assistance.

## 2. Target Users

Our primary customers are:

- Independent medical store owners.
- Retail pharmacy businesses.
- Owners managing multiple pharmacy branches.
- Small and medium-sized pharmacy chains.

Hospital pharmacies and hospital/in-patient pharmacy operations are outside the initial scope.

## 3. How the Platform Will Work

### Step 1: Owner Registration

A pharmacy owner visits our platform and creates an account using either:

- Email address.
- Mobile number.

The owner verifies their contact details and accesses the platform.

### Step 2: Pharmacy Registration

After registration, the owner selects their business type:

- Single Pharmacy — for owners managing one medical store.
- Multiple Pharmacies — for owners managing multiple branches.

The owner then enters basic pharmacy information, including:

- Pharmacy name.
- Owner name.
- Contact number.
- State.
- District.
- City or town.
- Complete address.
- PIN code.

After submitting these details, the owner is redirected to the dashboard.

### Step 3: Owner Dashboard

The owner receives a dedicated dashboard to manage their pharmacy business.

The dashboard will provide access to:

- Pharmacy profile.
- Business information.
- Drug licence details.
- Pharmacist information.
- Documents.
- Website management.
- QR code management.
- Subscription and billing.
- AI tools.
- Notifications and reports.

The owner should be able to complete their profile progressively instead of being forced to provide every detail during registration.

## 4. Single Pharmacy and Multiple Pharmacy Architecture

The platform must support both individual pharmacies and pharmacy chains.

For example:

A single pharmacy owner may manage:

- Yadav Medical Store — Lucknow.

A business owner managing multiple pharmacies may have:

- Yadav Medical Store — Lucknow.
- Yadav Pharmacy — Kanpur.
- Yadav Medical Hall — Noida.

The system will use an Organization → Stores architecture internally.

Every customer account will have an organization, even if it initially contains only one store.

A single-store customer must be able to add more stores in the future without changing their existing account structure.

Subscription management will operate at the organization level, with store limits controlled by the selected subscription plan.

## 5. Pharmacy Website Builder

One of the platform's core features is providing every registered pharmacy with its own public-facing website.

Each pharmacy will receive a website using our platform's subdomain.

For example:

`yadavmedical.ourplatform.com`

Pharmacy owners will be able to:

- Customize pharmacy information.
- Add pharmacy images and branding.
- Display their drug licence information.
- Display appointed pharmacist information.
- Add contact and location details.
- Manage website content.
- Configure SEO metadata.
- Connect their own custom domain.

Custom domain registration and renewal costs will be borne separately by the customer.

The platform should also provide a QR code for each pharmacy. Customers can scan the QR code to open the pharmacy's website.

The QR code should use a permanent redirect mechanism so that changing a website domain does not invalidate previously printed QR codes.

## 6. Pharmacy Information and Compliance Management

The platform will provide structured management of pharmacy-related information.

This includes:

- Drug licence details.
- Licence numbers and validity dates.
- Pharmacist details.
- Pharmacist registration numbers.
- Pharmacist photographs.
- Pharmacy documents.
- Document expiry dates.
- Renewal reminders.

The system should support configurable compliance requirements rather than hardcoding assumptions about government regulations.

We also want an internal Pharmacy Compliance Score or Website Readiness Score to help owners identify incomplete information.

This score must not be represented as government approval or certification.

## 7. AI-Powered Features

We want to integrate AI into the platform to make it more useful and differentiated.

### A. AI Pharmacy Assistant

An AI-powered assistant that helps pharmacy owners understand platform features, organize their pharmacy information, and get guidance related to pharmacy operations.

It should not independently diagnose patients or prescribe medicines.

### B. Document Scanner (OCR + LLM)

Owners should be able to upload documents such as drug licences and pharmacist certificates.

The system will:

1. Extract text using OCR.
2. Process extracted information using an LLM.
3. Identify relevant fields.
4. Present extracted information in a structured format.
5. Allow the owner to review and confirm the data before saving.

AI-extracted information must never be treated as verified automatically.

### C. AI Website Content Generator

Pharmacy owners should be able to generate professional website content using AI.

Examples include:

- Pharmacy introduction.
- About Us.
- Services.
- Website descriptions.
- SEO titles and descriptions.
- Location-related content.

Generated content should remain editable and require owner approval before publication.

## 8. Subscription-Based Business Model

The platform will operate on a subscription model.

Initial proposed plans:

| Plan | Monthly Price | Store Limit |
|---|---:|---:|
| Basic | ₹99 | 1 |
| Professional | ₹249 | 5 |
| Business | ₹499 | 15 |

These are proposed prices and may change.

Additional business rules:

- Subscription belongs to the organization.
- Each plan has a fixed store limit.
- Adding stores is restricted when the plan limit is reached.
- Owners can upgrade their plans.
- Downgrades take effect at the end of the current billing cycle.
- A seven-day grace period applies after subscription expiry.
- During the grace period, the owner retains full access with reminders.
- After the grace period, the dashboard becomes read-only.
- Public pharmacy websites remain accessible.
- Payment restores the subscription according to the applicable billing rules.

Custom domain registration and renewal are separate customer expenses.

## 9. Additional Platform Features

The platform should also support:

- QR code generation and scan analytics.
- Website health monitoring.
- Google indexing and local SEO support.
- Website visitor analytics.
- Licence and document expiry reminders.
- Email and WhatsApp notifications.
- Team and staff management.
- Organization ownership transfer.
- Activity history and audit logs.
- Store activation and closure management.

## 10. Technical Architecture

The application will be developed using:

**Backend**
- Laravel.
- PHP.
- MySQL.

**Frontend**
- Filament 5.
- Tailwind CSS 4.
- Blade.
- Vite.

**AI Integration**
- LLM APIs.
- OCR services.
- AI-based content generation.

**Infrastructure**
- AWS-compatible cloud infrastructure.
- Object storage for documents and images.
- Queue processing for background jobs.
- Redis for caching, queues, and rate limiting where appropriate.

The application should follow a modular and maintainable architecture.

Important considerations:

- Multi-tenant data isolation.
- Organization-level subscription management.
- Store-level data management.
- Secure authentication and authorization.
- Role-based access control.
- Database integrity.
- Scalable background processing.
- Secure document storage.
- API-ready architecture.

## 11. Development Approach

We want to develop the platform in clearly defined stages.

The first priority is to establish a stable foundation:

1. Owner Registration & Authentication.
2. Single / Multiple Pharmacy Selection.
3. Organization & Store Registration.
4. Owner Roles & Permissions.
5. Owner Dashboard.
6. Business Profile Management.
7. Pharmacy / Store Management.
8. Team & Staff Management.
9. Drug Licence & Pharmacist Management.
10. Document Management.
11. Subscription & Plan Management.
12. Payment & Billing.
13. Pharmacy Website Management.
14. Custom Domain & QR Code Management.
15. AI Pharmacy Assistant.
16. Document Scanner (OCR + LLM).
17. AI Website Content Generator.
18. Notifications & Reminders.
19. Analytics & Reports.
20. Security & Activity Logs.
21. Settings & Support.
22. Testing & Production Deployment.

Each stage should be completed and tested before moving to the next stage.

## 12. Product Vision

Our long-term vision is to create a complete digital platform for independent pharmacies and pharmacy chains.

We want a small pharmacy owner to have access to the same quality of digital infrastructure that larger pharmacy businesses can afford.

The platform should be:

- Affordable for small medical stores.
- Easy to use for non-technical owners.
- Scalable for pharmacy chains.
- Secure and reliable.
- AI-enabled.
- Modular enough to support future business features.

The goal is not simply to provide pharmacy websites. The goal is to build a complete digital ecosystem that helps retail pharmacies establish, manage, and grow their online presence.
