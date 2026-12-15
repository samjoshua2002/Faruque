USE faruque_lab;

-- Research page reuses research_areas (home page cards) with a longer text + its own image
ALTER TABLE research_areas
  ADD COLUMN IF NOT EXISTS page_description TEXT NULL AFTER description,
  ADD COLUMN IF NOT EXISTS page_image VARCHAR(255) NULL AFTER image;

UPDATE research_areas SET page_image = image;
UPDATE research_areas SET page_image='assets/images/research/energy-harvesting.jpg' WHERE title='Energy Harvesting';

UPDATE research_areas SET page_description='Structural control reduces unwanted vibrations caused by external loads: seismic or wind loads on buildings and bridges, wave loads on naval structures, and flow-induced vibrations on aircraft. Our group develops passive, active, and semi-active control methods and algorithms for buildings, bridges, vehicles, and helicopters. We also extend systems and control theory to biological systems, autonomous vehicles, and morphing structures.' WHERE title='Structural Dynamics & Control';
UPDATE research_areas SET page_description='Energy harvesting scavenges electrical energy from ambient sources such as fluid flow and the vibrations of vehicles and structures. Our group designs harvesters that exploit linear and nonlinear dynamics. For linear harvesters, we study the dynamics of harvester arrays and their interaction in electro-magneto-mechanical fields. For nonlinear harvesters, we study and exploit large-orbit periodic motion and chaotic dynamics in multiphysics environments. Harvesters are designed on piezoelectric, electromagnetic, and hybrid transduction principles.' WHERE title='Energy Harvesting';
UPDATE research_areas SET page_description='"Smart structures" are structures that can adapt to environmental conditions according to design requirements, with adjustments made to improve efficiency or safety. Combining them with the sophistication of materials science, information technology, measurement science, sensors, actuators, signal processing, nanotechnology, cybernetics, artificial intelligence, and biomimetics gives Smart Intelligent Structures. These structures sense their environment, self-diagnose their condition, and adapt in ways that make the design more useful and efficient. Our group works on the modelling and control of such systems, including soft and composite materials.' WHERE title='Smart Structures';
UPDATE research_areas SET page_description='Mathematical models are used to simulate, and sometimes control, large-scale dynamical systems such as long-span flexible bridges and turbine blades. The growing need for accuracy has produced highly complex models, so model reduction (system approximation) is often necessary given limits on computation and storage. Approximating large-scale dynamical systems combines system theory with numerical linear algebra and addresses the trade-off between accuracy and complexity. Particular attention is given to numerical aspects, simulation, and practical applications. The team is currently developing reduced-order models for turbine blades and blisks using advanced analytical techniques.' WHERE title='Reduced Order Modelling';
UPDATE research_areas SET page_description='Nonlinear systems can show rich behaviour such as multiple equilibria, limit cycles, and chaos, which linear control theory cannot handle directly. Our group develops control and estimation methods for nonlinear systems and for distributed-parameter systems governed by partial differential equations, such as beams, plates, and flexible structures. The aim is to stabilise, regulate, or exploit complex dynamics in applications including energy harvesters, flexible structures, and autonomous vehicles.

Our work includes nonlinear control and observer design, control of distributed-parameter systems, and the control of chaos, where small, well-timed perturbations steer a chaotic system onto a desired stable orbit. All algorithms are verified numerically.' WHERE title='Nonlinear & PDE Control';

CREATE TABLE IF NOT EXISTS research_facilities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  image VARCHAR(255) NOT NULL,
  caption VARCHAR(255) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0
);
TRUNCATE research_facilities;
INSERT INTO research_facilities (image,caption,sort_order) VALUES
('assets/images/research/facility-1.jpg','Research facility',1),
('assets/images/research/facility-2.jpg','Research facility',2),
('assets/images/research/facility-3.jpg','Research facility',3);

DELETE FROM settings WHERE `key` LIKE 'researchpage_%';
INSERT INTO settings (`key`,`value`) VALUES
('researchpage_heading','Engineering the Dynamics of Smarter Systems'),
('researchpage_intro','Our research explores how complex engineering systems behave, how their dynamics can be controlled, and how those dynamics can be transformed into useful functionality.'),
('researchpage_tags','Structural Dynamics|Nonlinear Systems|Smart Structures|Energy Harvesting'),
('researchpage_overview_heading','Understanding. Modelling. Controlling.'),
('researchpage_overview_text','Every engineered system, from a building under dynamic loading to a wing in flight or a vibrating beam harvesting energy, is ultimately governed by how it moves and responds over time. Our group studies engineering systems through this lens, building mathematical models that capture their dynamics, analysing how they behave, and designing controls and devices that exploit or suppress that behaviour.

Our work spans continuous system modelling, reduced-order and data-driven methods, and the analysis and control of both linear and nonlinear systems. We apply these ideas to smart systems, vibration energy harvesting, and soft and composite materials, where nonlinearities such as bistability, impacts, and chaos are not obstacles but opportunities for broadband performance. By combining theory, computation, and experiments, we aim to turn the dynamics of a system into better design, sensing, and control.'),
('researchpage_overview_image','assets/images/research/overview.jpg'),
('researchpage_facilities_heading','From Simulation to Experiment'),
('researchpage_facilities_text','Research moves beyond theoretical models. Experimental investigations allow us to test hypotheses, validate computational models and understand how systems behave under real-world conditions.');
