**Product Requirements Document (PRD)**

**Project Name:** SDG Monitoring and Reporting System  
**Prepared by:** Helder Chebre  
**Date:** 2025-10-03  
**Version:** 1.0

---

## 1. Purpose
The SDG Monitoring and Reporting System is a web-based application designed to track Sustainable Development Goals (SDGs), their indicators, and associated data points from multiple sources over time. The system provides **real-time reporting, historical tracking, multi-organization data integration, and user access control** to support government agencies, NGOs, and international organizations in SDG monitoring.

## 2. Scope
The system will allow users to:

1. Manage SDGs and their related indicators.
2. Track indicator progress over time with historical data.
3. Associate multiple organizations as data sources for each indicator.
4. Categorize indicators and monitor their status.
5. Allow role-based access for administrators, contributors, and viewers.
6. Generate reports and visualizations for analysis and decision-making.

## 3. Functional Requirements

### 3.1 SDG Management
- CRUD operations for SDGs.
- Each SDG must include: number, title, description.
- Display all SDGs with their indicators.

### 3.2 Indicator Management
- CRUD operations for indicators.
- Each indicator must include code, title, description, unit, target value, status, and category.
- Indicators can have multiple data sources (organizations).

### 3.3 Indicator Category
- Predefined or custom categories (Economic, Social, Environmental).
- Assign one category per indicator (optional).

### 3.4 Indicator Status
- Predefined statuses (Achieved, Needs Attention, At Risk) with color codes.
- Assign one status per indicator (optional).
- Status can be automatically updated based on actual vs target values (future enhancement).

### 3.5 Data Point Management
- CRUD operations for each indicator’s data points.
- Each data point includes year, value, unit, source organization, and notes.
- Historical data tracking for progress over time.

### 3.6 Organization Management
- Manage organizations reporting on indicators.
- Each organization includes name, type, and contact information.
- Link organizations to indicators as data sources.

### 3.7 User Management & Access Control
- Users have roles: Admin, Contributor, Viewer.
- Optional association with an organization.
- Role-based permissions: Admin (full access), Contributor (add/edit data points), Viewer (view-only).

### 3.8 Reporting & Visualization
- Dashboards showing SDG and indicator status.
- Historical trends for indicators.
- Filters by SDG, indicator, organization, or year.
- Status visualization using color codes.

## 4. Non-Functional Requirements
- **Performance:** Efficient handling of large data.
- **Security:** Role-based access, encrypted passwords, HTTPS.
- **Scalability:** Support adding more SDGs, indicators, and organizations.
- **Usability:** Clean, intuitive interface with dashboards and tables.
- **Auditability:** Track creation and modification timestamps.

## 5. Database Design

**Core Tables:**
1. SDG (id, number, title, description, created_at, updated_at)
2. Indicator (id, sdg_id, code, title, description, unit, category_id, status_id, target_value, created_at, updated_at)
3. Indicator_Category (id, name, description)
4. Indicator_Status (id, name, color_code, description)
5. Data_Point (id, indicator_id, year, value, unit, source, notes, created_at, updated_at)
6. Organization (id, name, type, contact_info, created_at, updated_at)
7. User (id, name, email, password_hash, role, organization_id, created_at, updated_at)
8. Indicator_Data_Source (id, indicator_id, organization_id, preferred_source, notes)

## 6. Relationships Overview
- SDG → Indicator: One-to-Many
- Indicator → Indicator_Category: Many-to-One (optional)
- Indicator → Indicator_Status: Many-to-One (optional)
- Indicator → Data_Point: One-to-Many
- Indicator ↔ Organization: Many-to-Many via Indicator_Data_Source
- User → Organization: Many-to-One (optional)
- Data_Point → Organization: Many-to-One (optional)

## 7. Sample Use Cases
1. Admin adds a new SDG.
2. Contributor adds a data point.
3. Viewer checks dashboard.
4. System flags indicators that did not meet target.

## 8. Public (Citizen) Dashboard Requirements

### 8.1 Purpose
The Public Dashboard is designed for **citizens, media, researchers, and stakeholders** to easily understand SDG progress without requiring login. It emphasizes **transparency, clarity, and visual storytelling** rather than data entry.

### 8.2 Public Dashboard Features

#### 8.2.1 SDG Overview Page
- Display all **17 SDGs** as cards or tiles.
- Each SDG card shows:
  - SDG number and title
  - Icon or color-coded badge
  - Overall progress indicator (e.g., percentage or traffic-light status)
- Clicking an SDG opens its detailed view.

#### 8.2.2 SDG Detail Page
- SDG title and description
- Summary metrics:
  - Number of indicators
  - % achieved / on track / at risk
- Indicator list displayed as a table or expandable list:
  - Indicator code and title
  - Latest value
  - Year
  - Status (color-coded)

#### 8.2.3 Indicator Detail Page
- Indicator description and metadata
- Latest reported value and source
- Historical trend chart (line or bar chart)
- Target vs actual comparison
- Data source attribution (organization name)

#### 8.2.4 Filters and Search
- Filter by:
  - SDG
  - Year
  - Indicator status
- Search indicators by name or code

#### 8.2.5 Data Transparency
- Display data sources clearly
- Show last updated date
- Optional download of indicator data (CSV/Excel)

---

## 9. Internal (Admin & Contributor) Dashboard

### 9.1 Admin Dashboard
- System overview:
  - Total SDGs, indicators, data points
  - Indicators missing recent data
- Data quality alerts
- User and organization management shortcuts

### 9.2 Contributor Dashboard
- Indicators assigned to contributor’s organization
- Pending or missing data submissions
- Data entry and edit history

---

## 10. Backend Architecture

### 10.1 System Architecture
- **Frontend:** Web application (React / Vue / Blade)
- **Backend:** RESTful or GraphQL API (Laravel, Django, or similar)
- **Database:** Relational database (PostgreSQL or MySQL)
- **Authentication:** JWT or session-based authentication

### 10.2 Backend Modules

#### 10.2.1 SDG Module
- CRUD APIs for SDGs
- Public read-only endpoints

#### 10.2.2 Indicator Module
- CRUD APIs for indicators
- Validation of indicator codes and SDG mapping
- Status calculation service (future enhancement)

#### 10.2.3 Data Point Module
- Data submission and validation
- Duplicate and consistency checks
- Historical versioning support

#### 10.2.4 Organization Module
- Manage reporting organizations
- Link organizations to indicators

#### 10.2.5 User & Access Control Module
- Role-based access control (RBAC)
- Organization-scoped permissions

#### 10.2.6 Public API Module
- Optimized read-only endpoints for dashboards
- Cached responses for performance
- No authentication required for public data

---

## 11. Data Flow (High Level)

1. Admin defines SDGs and indicators
2. Organizations submit data via contributors
3. Data stored as historical data points
4. Backend aggregates latest values
5. Public dashboard consumes aggregated APIs

---

## 12. Non-Functional Requirements (Extended)

- **Performance:** Public dashboard pages must load under 3 seconds
- **Caching:** Use server-side caching for public endpoints
- **Accessibility:** WCAG-compliant UI for public users
- **Localization:** Support multiple languages (future)

---

## 13. Future Enhancements
- Automatic indicator status calculation
- Map-based visualization (GIS integration)
- Open Data API for researchers
- Mobile-first public dashboard
- AI-assisted data quality checks



# Government Project Proposal

## Project Title
**National SDG Monitoring, Reporting, and GIS Visualization Platform**

## Proponent
Government of the Democratic Republic of Timor-Leste  
(Aligned with National Development Plan and SDG Commitments)

## Implementing Institution
Central coordination unit (e.g. National Statistics Directorate / Planning & Monitoring Authority) in collaboration with line ministries and municipalities.

---

## 1. Background and Rationale

Timor-Leste, as a committed member of the United Nations, has adopted the **2030 Agenda for Sustainable Development** and its 17 Sustainable Development Goals (SDGs). Effective monitoring and reporting of SDG indicators remain a critical challenge due to:

- Fragmented data across ministries and municipalities
- Limited historical tracking of indicators
- Lack of centralized public transparency platforms
- Absence of geospatial (GIS) visualization for sub-national analysis

This project proposes the development of a **National SDG Monitoring, Reporting, and GIS Visualization Platform** to support evidence-based policymaking, transparency, and public accountability.

---

## 2. Objectives

### 2.1 General Objective
To establish a centralized, reliable, and transparent digital platform for monitoring, reporting, and visualizing SDG progress at national and sub-national levels in Timor-Leste.

### 2.2 Specific Objectives
- Strengthen national SDG reporting mechanisms
- Harmonize data collection across institutions
- Enable GIS-based visualization at municipality, administrative post, and suku levels
- Improve public access to SDG data
- Support international reporting (UN, World Bank, development partners)

---

## 3. Alignment with Timor-Leste National Reporting Workflow

### 3.1 Institutional Data Flow

1. **Line Ministries & Agencies**
   - Health, Education, Agriculture, Infrastructure, Social Solidarity, etc.
   - Responsible for sectoral indicators

2. **Municipal Administrations**
   - Provide disaggregated and location-based data
   - Validate sub-national figures

3. **Central Coordinating Body**
   - Consolidates and validates national indicators
   - Approves official SDG values

4. **Public & International Partners**
   - Access validated data via dashboards and open APIs

The proposed system digitally formalizes this workflow.

---

## 4. Scope of Work

### 4.1 System Development
- Design and implement SDG database and APIs
- Develop public and internal dashboards
- Integrate GIS-based mapping

### 4.2 Data Management
- Indicator definition and metadata management
- Historical data storage
- Data validation and approval workflows

### 4.3 GIS Integration

#### 4.3.1 Geographic Levels
- National
- Municipality
- Administrative Post
- Suku (where data is available)

#### 4.3.2 GIS Capabilities
- Choropleth maps per indicator
- Time-based map comparison
- Indicator filtering by geography
- GeoJSON-based data rendering

GIS data will link to indicators via:
- `indicator_id`
- `area_code` (aligned with national administrative codes)

---

## 5. System Architecture

### 5.1 Backend
- Centralized SDG database (PostgreSQL + PostGIS)
- RESTful APIs for internal and public access
- Role-based access control

### 5.2 Frontend
- Public SDG Portal (citizen-facing)
- Secure Admin & Contributor Portal
- Interactive GIS map interface

### 5.3 Security and Governance
- Authentication for internal users
- Audit trails for data changes
- Read-only public access

---

## 6. Public Transparency & Citizen Engagement

- Open SDG dashboard without login
- Simple explanations for indicators
- Visual progress status (color-coded)
- GIS maps showing regional disparities
- Downloadable open data

---

## 7. Expected Outputs

- National SDG digital platform
- Centralized SDG indicator database
- GIS-enabled SDG maps
- Improved national and international reporting

---

## 8. Expected Outcomes

- Improved data-driven policymaking
- Enhanced coordination among institutions
- Increased public trust through transparency
- Strengthened international reporting credibility

---

## 9. Sustainability and Capacity Building

- Training for ministry and municipal staff
- Use of open-source technologies
- Modular system for future expansion

---

## 10. Risks and Mitigation

| Risk | Mitigation |
|------|-----------|
| Inconsistent data | Standardized indicators & validation |
| Limited technical capacity | Training and documentation |
| Data delays | Automated reminders & dashboards |

---

## 11. Implementation Phases

1. Requirements validation & stakeholder engagement
2. System and database development
3. GIS integration and testing
4. Pilot with selected ministries and municipalities
5. National rollout

---

## 12. Future Expansion

- Integration with national census and surveys
- Advanced GIS analytics
- Mobile data collection
- Alignment with National Development Plan indicators

---

**End of Proposal**

