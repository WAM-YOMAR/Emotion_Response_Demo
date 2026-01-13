# Emotion Response Demo

This repository contains materials related to the research paper:

**Neutral by Default? Replicating User Vocal Responses to Negative Affective Cues in Conversational Agents**

---

## Overview

This project studies how people respond with speech when acting as a conversational agent facing users who express negative emotions, such as anger, sadness, or fear.

Participants provided spoken responses, which were analyzed to understand common and effective response strategies.

---

## Key Idea

Most people naturally respond in a **neutral or gently positive way**, suggesting that neutrality is a safe and effective default when handling negative emotions in conversational agents.

---

## Contents

This repository may include:
- Emotional scenarios  
- Website code  
---

## Purpose

The goal is to support the design of **emotion-aware conversational agents** that respond calmly, appropriately, and adaptively to users’ emotions.

---

## Study Design and Procedure Details

### A.1 Study Design Rationale

This study adopts a role switching paradigm in which participants respond as if they were the conversational agent, rather than interacting with a preprogrammed system. This design elicits situated human response strategies under constraints similar to real deployments, including limited context, brief turns, and the need to de escalate negative affect while remaining helpful. By focusing on first turn responses to negative emotions, the paradigm emphasizes interactional competence rather than emotion recognition accuracy.

The study constitutes a theory confirming partial replication of prior role switching work on emotion aware voice assistants. Core elements such as negative emotion scenarios and stance analysis are preserved, while the design is extended through gender balanced sampling, updated scenario materials, inclusion of female agent voices, and expanded acoustic analysis.

---

### A.2 Emotional Scenarios and Stimuli

Three negative emotion scenarios were used: anger, sadness, and fear. Scenarios were adapted from prior role switching research and revised to reflect contemporary everyday contexts. Each scenario consisted of a short spoken description delivered by a synthetic agent voice, conveying emotional distress without explicit instructions on how participants should respond.

Both male and female agent voices were included to examine potential effects of agent voice gender. Scenario materials were reviewed and refined through an online pre study to ensure clarity and consistent emotional interpretation.

---

### A.3 Web Interface and Interaction Flow

The study was implemented as a web based interface accessible via a public link. After providing consent, participants interacted with emotionally expressive agent icons representing each scenario.

For each scenario, participants:
- Selected a scenario to trigger playback of the agent’s emotional utterance  
- Produced a single spontaneous vocal response intended to comfort, de escalate, or regulate the agent’s emotion  
- Recorded their response using their device’s built in microphone  

Responses were unguided, with no prompts specifying content, tone, or strategy, and were limited to one turn per scenario to approximate realistic conversational constraints.

---

### A.4 Participants and Sampling

Participants were recruited via the Prolific platform and screened for native English proficiency, ages 20 to 50, and no self reported hearing or vision impairments. From an initial pool of 60 respondents, 10 were excluded due to missing, incorrect, or unintelligible audio recordings.

The final sample consisted of 50 participants, including 25 female and 25 male participants. Participants received £4.50 compensation. Mean ages were 30.19 years for women and 28.51 years for men.

---

### A.5 Speech Recording and Analysis Pipeline

Audio responses were recorded as 48 kHz mono WAV files and uploaded for offline analysis. Affective states were inferred using Vokaturi, and acoustic features were extracted using Librosa and openSMILE. Analyses focused on prosodic features relevant to emotion regulation, including speech tempo and spectral centroid variability.

Given the non normal distributions typical of prosodic data, nonparametric statistical tests were applied where appropriate. Effect sizes and confidence intervals were reported for all key contrasts.

---

### A.6 Ethics, Privacy, and Data Availability

All participants provided informed consent. The study was conducted anonymously, with data collection limited to voice recordings, questionnaire responses, and basic demographic information. Materials, code, and an anonymized demo interface are publicly available to support transparency and replication.

## Citation

If you use this work, please cite:

Ma, Y., Zhang, Y., Fu, D., Zubicueta Portales, S., & Fjeld, M.  
*Neutral by Default? Replicating User Vocal Responses to Negative Affective Cues in Conversational Agents.*  
Proceedings of the ACM Conference on Human-Robot Interaction (HRI). 
